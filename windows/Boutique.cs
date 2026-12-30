// Programme ouvert par l'icône « Boutique de quartier » du bureau.
// Il prépare les données, démarre le serveur PHP, ouvre la boutique dans une fenêtre,
// et arrête tout quand on le ferme. Compilé par GitHub avec le compilateur C# fourni dans Windows.
using System;
using System.Collections.Generic;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.Net;
using System.Net.NetworkInformation;
using System.Net.Sockets;
using System.Reflection;
using System.Runtime.InteropServices;
using System.Security.Cryptography;
using System.Text;
using System.Threading;
using System.Windows.Forms;

[assembly: AssemblyTitle("Boutique de quartier")]
[assembly: AssemblyProduct("Boutique de quartier")]

static class Programme
{
    // Même nom dans boutique.iss : le Setup demande de fermer la boutique avant une mise à jour
    const string Verrou = "BoutiqueDeQuartierOuverte";

    [STAThread]
    static int Main(string[] options)
    {
        // --test : sans fenêtre de navigateur ni message, pour l'essai automatique
        bool test = Array.IndexOf(options, "--test") >= 0;
        Application.EnableVisualStyles();
        Application.SetCompatibleTextRenderingDefault(false);

        bool premier;
        using (new Mutex(true, Verrou, out premier))
        {
            Serveur serveur = new Serveur();
            if (!premier)
            {
                // Déjà ouverte : on montre seulement la boutique
                if (!test && File.Exists(serveur.FichierPort)) Navigateur.Ouvrir(serveur.AdresseEnregistree());
                return 0;
            }
            using (Fenetre fenetre = new Fenetre(serveur, test))
            {
                Application.Run(fenetre);
                return fenetre.CodeSortie;
            }
        }
    }
}

// Prépare les données et fait tourner PHP
class Serveur : IDisposable
{
    readonly string racine = AppDomain.CurrentDomain.BaseDirectory;
    public readonly string Donnees;
    public int Port { get; private set; }
    Process php;
    Travail travail;
    readonly Queue<string> dernieresLignes = new Queue<string>();

    public string Sauvegardes { get { return Path.Combine(Donnees, "sauvegardes"); } }
    public string FichierPort { get { return Path.Combine(Donnees, "port.txt"); } }
    public string FichierVersion { get { return Path.Combine(Donnees, "nouvelle-version.txt"); } }
    public readonly string ClePc = Guid.NewGuid().ToString("N");   // change à chaque ouverture
    public string Racine { get { return racine; } }
    public string Journal { get { return Path.Combine(Donnees, "journal.txt"); } }
    public string Adresse { get { return "http://127.0.0.1:" + Port; } }
    string Php { get { return Path.Combine(racine, "php", "php.exe"); } }
    string Projet { get { return Path.Combine(racine, "app"); } }

    public Serveur()
    {
        string local = Environment.GetEnvironmentVariable("LOCALAPPDATA");
        if (string.IsNullOrEmpty(local)) local = Environment.GetFolderPath(Environment.SpecialFolder.LocalApplicationData);
        Donnees = Path.Combine(local, "BoutiqueDeQuartier");
    }

    public string AdresseEnregistree()
    {
        return "http://127.0.0.1:" + File.ReadAllText(FichierPort).Trim();
    }

    public void Demarrer()
    {
        foreach (string dossier in new[] {
            "sauvegardes", "photos/produits", "photos/clients", "storage/logs", "storage/app/public",
            "storage/framework/cache/data", "storage/framework/sessions", "storage/framework/views" })
        {
            Directory.CreateDirectory(Path.Combine(Donnees, dossier.Replace('/', Path.DirectorySeparatorChar)));
        }
        File.Delete(FichierPort);
        File.WriteAllText(Journal, DateTime.Now + Environment.NewLine);

        Executer("artisan boutique:demarrer \"" + Sauvegardes + "\"", 180);

        Port = ChoisirPort();
        travail = new Travail();
        php = new Process();
        // 0.0.0.0 : un téléphone du même Wi-Fi peut aussi se connecter
        php.StartInfo = Preparer("-d opcache.enable_cli=1 -S 0.0.0.0:" + Port + " \"" + Path.Combine(racine, "routeur.php") + "\"", Path.Combine(Projet, "public"));
        php.OutputDataReceived += Noter;
        php.ErrorDataReceived += Noter;
        php.Start();
        travail.Ajouter(php);
        php.BeginOutputReadLine();
        php.BeginErrorReadLine();

        Attendre();
        File.WriteAllText(FichierPort, Port.ToString());
    }

    public bool Arrete { get { return php == null || php.HasExited; } }

    ProcessStartInfo Preparer(string arguments, string dossier)
    {
        ProcessStartInfo info = new ProcessStartInfo(Php, "-c \"" + Path.Combine(racine, "php", "php.ini") + "\" -d extension_dir=\"" + Path.Combine(racine, "php", "ext") + "\" " + arguments);
        info.WorkingDirectory = dossier;
        info.UseShellExecute = false;
        info.CreateNoWindow = true;
        info.RedirectStandardOutput = true;
        info.RedirectStandardError = true;
        info.StandardOutputEncoding = Encoding.UTF8;
        info.StandardErrorEncoding = Encoding.UTF8;

        Dictionary<string, string> reglages = new Dictionary<string, string> {
            { "APP_NAME", "Boutique de quartier" }, { "APP_ENV", "production" }, { "APP_DEBUG", "false" },
            { "APP_KEY", Cle() }, { "APP_LOCALE", "fr" }, { "APP_FALLBACK_LOCALE", "fr" },
            { "BOUTIQUE_PC", "true" }, { "BOUTIQUE_PHOTOS", Path.Combine(Donnees, "photos") },
            { "LARAVEL_STORAGE_PATH", Path.Combine(Donnees, "storage") },
            { "DB_CONNECTION", "sqlite" }, { "DB_DATABASE", Path.Combine(Donnees, "database.sqlite") },
            { "DB_TRANSACTION_MODE", "IMMEDIATE" }, { "DB_BUSY_TIMEOUT", "5000" },
            { "SESSION_DRIVER", "file" }, { "CACHE_STORE", "file" }, { "QUEUE_CONNECTION", "sync" },
            { "BOUTIQUE_CLE_PC", ClePc }, { "BOUTIQUE_NOUVELLE_VERSION", FichierVersion },
            { "LOG_CHANNEL", "daily" }, { "LOG_LEVEL", "error" }
        };
        foreach (KeyValuePair<string, string> r in reglages) info.EnvironmentVariables[r.Key] = r.Value;
        return info;
    }

    // Clé de chiffrement propre à ce PC, créée au premier démarrage
    string Cle()
    {
        string fichier = Path.Combine(Donnees, "cle.txt");
        if (!File.Exists(fichier))
        {
            byte[] hasard = new byte[32];
            using (RandomNumberGenerator g = RandomNumberGenerator.Create()) g.GetBytes(hasard);
            File.WriteAllText(fichier, "base64:" + Convert.ToBase64String(hasard));
        }
        return File.ReadAllText(fichier).Trim();
    }

    void Executer(string arguments, int secondes)
    {
        using (Process p = new Process())
        {
            p.StartInfo = Preparer(arguments, Projet);
            p.OutputDataReceived += Noter;
            p.ErrorDataReceived += Noter;
            p.Start();
            p.BeginOutputReadLine();
            p.BeginErrorReadLine();
            if (!p.WaitForExit(secondes * 1000)) { p.Kill(); throw new Exception("La préparation des données est trop longue."); }
            p.WaitForExit();   // laisse arriver les dernières lignes
            if (p.ExitCode != 0) throw new Exception("La préparation des données a échoué. La boutique n'a rien changé.\n"
                + "Si vous venez d'installer une nouvelle version, vous pouvez remettre l'ancienne, « Setup-precedent », depuis cette page :\n"
                + "https://github.com/BIG-G1246/boutique-quartier/releases/tag/application-pc");
        }
    }

    void Noter(object source, DataReceivedEventArgs e)
    {
        if (string.IsNullOrEmpty(e.Data)) return;
        lock (dernieresLignes)
        {
            dernieresLignes.Enqueue(e.Data);
            if (dernieresLignes.Count > 60) dernieresLignes.Dequeue();
        }
    }

    public void NoterNotification(string titre, string texte)
    {
        try { File.AppendAllText(Journal, "Notification : " + titre + " | " + texte.Replace("\n", ", ") + Environment.NewLine); }
        catch (IOException) { }
    }

    public void EcrireJournal(Exception erreur)
    {
        lock (dernieresLignes)
        {
            try { File.AppendAllText(Journal, erreur + Environment.NewLine + string.Join(Environment.NewLine, dernieresLignes.ToArray())); }
            catch (IOException) { }
        }
    }

    static int ChoisirPort()
    {
        for (int port = 8321; port < 8341; port++)
        {
            TcpListener essai = new TcpListener(IPAddress.Any, port);
            essai.ExclusiveAddressUse = true;
            try { essai.Start(); essai.Stop(); return port; }
            catch (SocketException) { }
        }
        throw new Exception("Aucun port n'est libre pour la boutique.");
    }

    void Attendre()
    {
        for (int i = 0; i < 120; i++)
        {
            if (php.HasExited) throw new Exception("Le serveur de la boutique s'est arrêté.");
            try
            {
                HttpWebRequest demande = (HttpWebRequest)WebRequest.Create(Adresse + "/up");
                demande.Proxy = null;
                demande.Timeout = 10000;
                using (demande.GetResponse()) return;
            }
            catch (WebException e)
            {
                if (e.Response != null) throw new Exception("La boutique répond avec une erreur.", e);
            }
            Thread.Sleep(500);
        }
        throw new Exception("La boutique met trop de temps à répondre.");
    }

    // Adresses à écrire dans l'application du téléphone
    public string[] AdressesReseau()
    {
        List<string> adresses = new List<string>();
        foreach (NetworkInterface carte in NetworkInterface.GetAllNetworkInterfaces())
        {
            IPInterfaceProperties ip = carte.GetIPProperties();
            // Une carte sans passerelle n'est pas reliée à une box ou à un Wi-Fi
            if (carte.OperationalStatus != OperationalStatus.Up || ip.GatewayAddresses.Count == 0) continue;
            foreach (UnicastIPAddressInformation a in ip.UnicastAddresses)
            {
                if (a.Address.AddressFamily == AddressFamily.InterNetwork) adresses.Add(a.Address + ":" + Port);
            }
        }
        return adresses.ToArray();
    }

    public void Dispose()
    {
        try { File.Delete(FichierPort); } catch (IOException) { }
        if (php != null && !php.HasExited) { try { php.Kill(); } catch (InvalidOperationException) { } }
        if (travail != null) travail.Dispose();
    }
}

// Lie PHP à ce programme : même si le programme est tué, Windows arrête aussi PHP
class Travail : IDisposable
{
    IntPtr poignee;

    [StructLayout(LayoutKind.Sequential)]
    struct Base
    {
        public long TempsProcessus, TempsTravail;
        public uint Options;
        public UIntPtr MemoireMin, MemoireMax;
        public uint Nombre;
        public UIntPtr Affinite;
        public uint Priorite, Planification;
    }

    [StructLayout(LayoutKind.Sequential)]
    struct Etendue
    {
        public Base Base;
        public ulong Io1, Io2, Io3, Io4, Io5, Io6;
        public UIntPtr MemoireProcessus, MemoireTravail, PicProcessus, PicTravail;
    }

    [DllImport("kernel32.dll", CharSet = CharSet.Unicode, SetLastError = true)]
    static extern IntPtr CreateJobObject(IntPtr securite, string nom);
    [DllImport("kernel32.dll", SetLastError = true)]
    static extern bool SetInformationJobObject(IntPtr travail, int classe, ref Etendue info, int taille);
    [DllImport("kernel32.dll", SetLastError = true)]
    static extern bool AssignProcessToJobObject(IntPtr travail, IntPtr processus);
    [DllImport("kernel32.dll", SetLastError = true)]
    static extern bool CloseHandle(IntPtr objet);

    public Travail()
    {
        poignee = CreateJobObject(IntPtr.Zero, null);
        Etendue info = new Etendue();
        info.Base.Options = 0x2000;   // JOB_OBJECT_LIMIT_KILL_ON_JOB_CLOSE
        SetInformationJobObject(poignee, 9, ref info, Marshal.SizeOf(typeof(Etendue)));
    }

    public void Ajouter(Process p) { AssignProcessToJobObject(poignee, p.Handle); }

    public void Dispose()
    {
        if (poignee != IntPtr.Zero) { CloseHandle(poignee); poignee = IntPtr.Zero; }
    }
}

static class Navigateur
{
    // Chrome ou Edge savent ouvrir une adresse comme une application, sans barre d'adresse
    public static void Ouvrir(string adresse)
    {
        string page = adresse + "/connexion";
        foreach (string nom in new[] { "chrome.exe", "msedge.exe" })
        {
            foreach (string cle in new[] { "HKEY_CURRENT_USER", "HKEY_LOCAL_MACHINE" })
            {
                string chemin = Microsoft.Win32.Registry.GetValue(cle + @"\Software\Microsoft\Windows\CurrentVersion\App Paths\" + nom, "", null) as string;
                if (string.IsNullOrEmpty(chemin) || !File.Exists(chemin.Trim('"'))) continue;
                Process.Start(chemin.Trim('"'), "--app=" + page);
                return;
            }
        }
        Process.Start(page);
    }
}

// Surveille le stock et les nouvelles versions, en dehors de la fenêtre pour ne jamais la bloquer
class Surveillant
{
    const string Publication = "https://github.com/BIG-G1246/boutique-quartier/releases/download/application-pc/";
    public const string Setup = Publication + "Boutique-de-quartier-Setup.exe";

    readonly Serveur serveur;
    readonly bool test;
    readonly Action<string, string, string> prevenir;   // titre, texte, adresse à ouvrir
    readonly string fichierVues;
    DateTime prochaineVersion = DateTime.MinValue;
    string versionSignalee = "";

    public Surveillant(Serveur serveur, bool test, Action<string, string, string> prevenir)
    {
        this.serveur = serveur;
        this.test = test;
        this.prevenir = prevenir;
        fichierVues = Path.Combine(serveur.Donnees, "alertes-vues.txt");
    }

    public void Demarrer()
    {
        Thread t = new Thread(delegate()
        {
            while (true)
            {
                // Une panne de réseau ou un fichier occupé : on réessaie au tour suivant
                try { VerifierStock(); } catch (Exception) { }
                try { VerifierVersion(); } catch (Exception) { }
                Thread.Sleep(test ? 3000 : 30000);
            }
        });
        t.IsBackground = true;
        t.Start();
    }

    static string Lire(string adresse, string cle)
    {
        WebRequest demande = WebRequest.Create(adresse);
        demande.Timeout = 15000;
        if (cle != null) { demande.Proxy = null; demande.Headers["X-Boutique-Pc"] = cle; }
        using (WebResponse reponse = demande.GetResponse())
        using (StreamReader lecteur = new StreamReader(reponse.GetResponseStream(), Encoding.UTF8)) return lecteur.ReadToEnd();
    }

    void VerifierStock()
    {
        Dictionary<string, string> vues = new Dictionary<string, string>();
        if (File.Exists(fichierVues))
        {
            foreach (string ligne in File.ReadAllLines(fichierVues))
            {
                string[] v = ligne.Split('\t');
                if (v.Length == 2) vues[v[0]] = v[1];
            }
        }

        List<string> neuves = new List<string>(), etats = new List<string>();
        foreach (string ligne in Lire(serveur.Adresse + "/api/pc/alertes", serveur.ClePc).Split('\n'))
        {
            string[] a = ligne.Split('\t');   // numéro, état, nom
            if (a.Length != 3) continue;
            etats.Add(a[0] + "\t" + a[1]);
            string avant;
            // Nouveau : pas encore signalé, ou bas la dernière fois et maintenant épuisé
            if (!vues.TryGetValue(a[0], out avant) || (avant == "bas" && a[1] == "epuise"))
                neuves.Add(a[2] + (a[1] == "epuise" ? " : épuisé" : " : stock bas"));
        }
        File.WriteAllLines(fichierVues, etats.ToArray());
        if (neuves.Count == 0) return;

        string texte = string.Join("\n", neuves.GetRange(0, Math.Min(4, neuves.Count)).ToArray()) + (neuves.Count > 4 ? "\n..." : "");
        prevenir(neuves.Count == 1 ? "Produit à refaire" : neuves.Count + " produits à refaire", texte, serveur.Adresse + "/produits");
    }

    void VerifierVersion()
    {
        if (DateTime.Now < prochaineVersion) return;
        prochaineVersion = DateTime.Now.AddMinutes(30);   // sans Internet, on réessaie dans une demi-heure
        Version installee = new Version(File.ReadAllText(Path.Combine(serveur.Racine, "version.txt")).Trim());

        // Après une mise à jour, l'ancienne annonce ne vaut plus rien
        Version connue;
        if (File.Exists(serveur.FichierVersion)
            && (!Version.TryParse(File.ReadAllText(serveur.FichierVersion).Trim(), out connue) || connue <= installee)) File.Delete(serveur.FichierVersion);

        string adresse = test ? Environment.GetEnvironmentVariable("BOUTIQUE_ESSAI_VERSION") : null;
        ServicePointManager.SecurityProtocol |= (SecurityProtocolType)3072;   // TLS 1.2, exigé par GitHub
        Version publiee;
        if (!Version.TryParse(Lire(adresse ?? Publication + "version.txt", null).Trim(), out publiee)) return;
        prochaineVersion = DateTime.Now.AddHours(6);
        if (publiee <= installee) return;

        File.WriteAllText(serveur.FichierVersion, publiee.ToString());
        if (versionSignalee == publiee.ToString()) return;
        versionSignalee = publiee.ToString();
        if (!test) Thread.Sleep(8000);   // laisse lire la notification du stock
        prevenir("Nouvelle version disponible", "Version " + publiee + ". Cliquez ici pour la télécharger, arrêtez la boutique, puis ouvrez le fichier.", Setup);
    }
}

class Fenetre : Form
{
    readonly Serveur serveur;
    readonly bool test;
    readonly Label etat = new Label();
    readonly Button ouvrir, telephone, sauvegardes, arreter;
    readonly System.Windows.Forms.Timer surveillance = new System.Windows.Forms.Timer();
    readonly NotifyIcon notification = new NotifyIcon();
    string adresseNotification;
    bool prete, enErreur;
    public int CodeSortie { get; private set; }

    public Fenetre(Serveur serveur, bool test)
    {
        this.serveur = serveur;
        this.test = test;
        Text = "Boutique de quartier";
        Icon = Icon.ExtractAssociatedIcon(Application.ExecutablePath);
        Font = new Font("Segoe UI", 10f);
        BackColor = Color.White;
        AutoScaleMode = AutoScaleMode.Dpi;
        AutoScaleDimensions = new SizeF(96f, 96f);
        ClientSize = new Size(380, 300);
        FormBorderStyle = FormBorderStyle.FixedSingle;
        MaximizeBox = false;
        StartPosition = FormStartPosition.CenterScreen;

        etat.Text = "La boutique démarre...";
        etat.SetBounds(24, 18, 332, 56);
        etat.TextAlign = ContentAlignment.MiddleLeft;
        Controls.Add(etat);

        ouvrir = Bouton("Ouvrir la boutique", 84, delegate { Navigateur.Ouvrir(serveur.Adresse); });
        ouvrir.BackColor = Color.FromArgb(20, 86, 214);
        ouvrir.ForeColor = Color.White;
        telephone = Bouton("Connecter un téléphone", 134, delegate { MontrerAdresses(); });
        sauvegardes = Bouton("Voir les sauvegardes", 184, delegate { Process.Start("explorer.exe", "\"" + serveur.Sauvegardes + "\""); });
        arreter = Bouton("Arrêter la boutique", 234, delegate { Close(); });

        notification.Icon = Icon;
        notification.Text = "Boutique de quartier";
        notification.BalloonTipClicked += delegate { if (adresseNotification != null) Process.Start(adresseNotification); };
        notification.DoubleClick += delegate { if (prete) Navigateur.Ouvrir(serveur.Adresse); };

        surveillance.Interval = 3000;
        surveillance.Tick += delegate
        {
            if (serveur.Arrete) Echouer(new Exception("Le serveur de la boutique s'est arrêté."));
        };
    }

    Button Bouton(string texte, int haut, EventHandler action)
    {
        Button b = new Button();
        b.Text = texte;
        b.SetBounds(24, haut, 332, 42);
        b.FlatStyle = FlatStyle.Flat;
        b.FlatAppearance.BorderColor = Color.FromArgb(200, 212, 232);
        b.Enabled = false;
        b.Click += action;
        Controls.Add(b);
        return b;
    }

    protected override void OnShown(EventArgs e)
    {
        base.OnShown(e);
        Thread t = new Thread(delegate()
        {
            Exception erreur = null;
            try { serveur.Demarrer(); }
            catch (Exception ex) { erreur = ex; }
            try { BeginInvoke((MethodInvoker)delegate { if (erreur == null) Reussir(); else Echouer(erreur); }); }
            catch (InvalidOperationException) { }   // fenêtre fermée pendant le démarrage
        });
        t.IsBackground = true;
        t.Start();
    }

    void Reussir()
    {
        prete = true;
        etat.Text = "La boutique est ouverte. Gardez cette fenêtre pendant que vous travaillez.";
        ouvrir.Enabled = telephone.Enabled = sauvegardes.Enabled = arreter.Enabled = true;
        surveillance.Start();
        notification.Visible = true;
        new Surveillant(serveur, test, Prevenir).Demarrer();
        if (!test) Navigateur.Ouvrir(serveur.Adresse);
    }

    // Appelé par le surveillant : la notification doit partir de la fenêtre
    void Prevenir(string titre, string texte, string adresse)
    {
        serveur.NoterNotification(titre, texte);
        try
        {
            BeginInvoke((MethodInvoker)delegate
            {
                adresseNotification = adresse;
                notification.ShowBalloonTip(10000, titre, texte, ToolTipIcon.Info);
            });
        }
        catch (InvalidOperationException) { }   // fenêtre déjà fermée
    }

    void Echouer(Exception erreur)
    {
        if (enErreur) return;
        enErreur = true;
        surveillance.Stop();
        serveur.EcrireJournal(erreur);
        CodeSortie = 1;
        if (!test)
        {
            MessageBox.Show(this, erreur.Message + "\n\nVos données sont gardées. Fermez puis rouvrez la boutique. Si le problème continue, envoyez ce fichier :\n" + serveur.Journal,
                "Boutique de quartier", MessageBoxButtons.OK, MessageBoxIcon.Error);
        }
        Close();
    }

    void MontrerAdresses()
    {
        string[] adresses = serveur.AdressesReseau();
        MessageBox.Show(this, adresses.Length == 0
            ? "Ce PC n'est relié à aucun réseau. Connectez-le au même Wi-Fi que le téléphone, puis réessayez."
            : "1. Mettez le téléphone sur le même Wi-Fi que ce PC.\n2. Dans l'application, écrivez cette adresse :\n\n" + string.Join("\n", adresses)
              + "\n\nSi Windows demande une autorisation pour PHP, choisissez « Autoriser ».",
            "Connecter un téléphone", MessageBoxButtons.OK, MessageBoxIcon.Information);
    }

    protected override void OnFormClosing(FormClosingEventArgs e)
    {
        // Pas d'arrêt au milieu de la préparation des données : elle finit seule en quelques secondes
        if (e.CloseReason == CloseReason.UserClosing && !prete && !enErreur && !test)
        {
            e.Cancel = true;
        }
        else if (e.CloseReason == CloseReason.UserClosing && prete && !enErreur && !test
            && MessageBox.Show(this, "Arrêter la boutique ? Les téléphones ne pourront plus s'y connecter.", "Boutique de quartier",
                MessageBoxButtons.YesNo, MessageBoxIcon.Question) != DialogResult.Yes)
        {
            e.Cancel = true;
        }
        base.OnFormClosing(e);
    }

    protected override void Dispose(bool tout)
    {
        if (tout) { surveillance.Dispose(); notification.Dispose(); serveur.Dispose(); }
        base.Dispose(tout);
    }
}
