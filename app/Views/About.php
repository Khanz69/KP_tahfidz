<?= $this->include('templates/Oort-Header') ?>

<main class="oort-shell">

    <!-- SIDEBAR -->
    <aside class="oort-sidebar">

        <div class="system-title">
            <h2>OORT ARCHIVE</h2>
            <span>Knowledge Environment System</span>
        </div>

        <div class="sidebar-group">
            <p class="group-title">PARA SYSTEM</p>

            <button onclick="window.open('https://sites.google.com/view/oort-altair/halaman-muka','_blank')">
                Altair Node
            </button>
            
            <button onclick="window.open('https://sites.google.com/view/akibahito/halaman-muka','_blank')">
                Akibahito Node
            </button>
            
            <button onclick="window.open('https://sites.google.com/view/temporal-mercury/replicia','_blank')">
                Replicia
            </button>

            <button onclick="window.open('https://desert-straw-899.notion.site/Personal-Website-a5a833ebf1834d43b201457d5c6878ca?source=copy_link', '_blank')">
                Observatory Log
            </button>
        </div>

        <div class="sidebar-group">
            <p class="group-title">ACTIVE MODE</p>

            <div class="mode-card">
                <span>Current Cognitive State</span>
                <h3>Reflection Mode</h3>
            </div>

            <div class="mode-card">
                <span>Emotional Climate</span>
                <h3>Stable / Foggy</h3>
            </div>
        </div>

        <div class="sidebar-group">
            <p class="group-title">SYSTEM STATUS</p>

            <div class="status-item">
                <span>Memory Nodes</span>
                <strong>24 Active</strong>
            </div>

            <div class="status-item">
                <span>Knowledge Index</span>
                <strong>Connected</strong>
            </div>

            <div class="status-item">
                <span>Archive Status</span>
                <strong>Operational</strong>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <section class="oort-main">

        <!-- TOPBAR -->
        <div class="oort-topbar">

            <div>
                <h1>Archive Observatory</h1>
                <p>
                    Fictionalized archive environment for emotional indexing,
                    knowledge mapping, and identity-oriented workflows.
                </p>
            </div>

            <div class="topbar-badge">
                OORT SYSTEM v1.2
            </div>

        </div>

        <!-- IFRAME -->
        <div class="viewer-panel">

            <div class="viewer-header">
                <span>ACTIVE NODE VIEWER</span>
            </div>

            <iframe
                id="contentFrame"
                src="https://c.oort678.my.id/Test/XGF34/Alya.php">
            </iframe>

        </div>

    </section>

</main>

<script>
    function loadFrame(url) {
        document.getElementById('contentFrame').src = url;
    }
</script>

<style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #0b1120;
        color: #e2e8f0;
        font-family: "Segoe UI", sans-serif;
    }

    .oort-shell {
        display: flex;
        min-height: 100vh;
        background:
            radial-gradient(circle at top left, #1e293b 0%, #0b1120 40%);
    }

    /* SIDEBAR */

    .oort-sidebar {
        width: 300px;
        background: rgba(15, 23, 42, 0.95);
        border-right: 1px solid rgba(255,255,255,0.05);
        padding: 25px;
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .system-title h2 {
        font-size: 24px;
        letter-spacing: 2px;
        margin-bottom: 5px;
    }

    .system-title span {
        color: #94a3b8;
        font-size: 13px;
    }

    .group-title {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 12px;
        letter-spacing: 1px;
    }

    .sidebar-group button {
        width: 100%;
        margin-bottom: 10px;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: #1e293b;
        color: #e2e8f0;
        text-align: left;
        transition: 0.3s;
        cursor: pointer;
    }

    .sidebar-group button:hover {
        background: #334155;
        transform: translateX(3px);
    }

    .mode-card,
    .status-item {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .mode-card span,
    .status-item span {
        display: block;
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 6px;
    }

    .mode-card h3,
    .status-item strong {
        font-size: 15px;
        font-weight: 600;
    }

    /* MAIN */

    .oort-main {
        flex: 1;
        padding: 25px;
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .oort-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .oort-topbar h1 {
        font-size: 32px;
        margin-bottom: 8px;
    }

    .oort-topbar p {
        color: #94a3b8;
        max-width: 700px;
        line-height: 1.6;
    }

    .topbar-badge {
        padding: 10px 16px;
        background: #1e293b;
        border-radius: 999px;
        font-size: 13px;
        color: #cbd5e1;
    }

    /* MOODBOARD */

    .moodboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
    }

    .mood-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 15px;
        padding: 20px;
        backdrop-filter: blur(8px);
        transition: 0.3s;
    }

    .mood-card:hover {
        transform: translateY(-3px);
        border-color: rgba(255,255,255,0.12);
    }

    .mood-card span {
        font-size: 12px;
        color: #94a3b8;
        display: block;
        margin-bottom: 8px;
    }

    .mood-card h3 {
        font-size: 18px;
    }

    /* VIEWER */

    .viewer-panel {
        flex: 1;
        background: rgba(15, 23, 42, 0.7);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
        display: flex;
        flex-direction: column;
    }

    .viewer-header {
        padding: 15px 20px;
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid rgba(255,255,255,0.05);
        font-size: 12px;
        letter-spacing: 1px;
        color: #94a3b8;
    }

    iframe {
        width: 100%;
        height: 75vh;
        border: none;
        background: white;
    }

    /* MOBILE */

    @media(max-width: 992px) {

        .oort-shell {
            flex-direction: column;
        }

        .oort-sidebar {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .oort-topbar {
            flex-direction: column;
            align-items: flex-start;
        }

        iframe {
            height: 60vh;
        }

    }

</style>

<?= $this->include('templates/Oort-Footer') ?>