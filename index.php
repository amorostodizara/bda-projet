<?php
session_start();
 include 'configpdo.php';


// API Simplifiée pour gérer les requêtes AJAX
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    $action = $_GET['action'];

    try {
        if ($action == 'getClients') {
            echo json_encode($pdo->query("SELECT * FROM client ORDER BY num_compte DESC")->fetchAll());
        } 
        elseif ($action == 'login') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);

    $user = $stmt->fetch();

if ($user) {

    $_SESSION['user'] = [
        'name' => $user['name'],
        'username' => $user['username']
    ];

    echo json_encode([
        'success' => true,
        'user' => $_SESSION['user']
    ]);
} 
    else {
        echo json_encode([
            'success' => false
        ]);
    }
}
elseif ($action == 'checkAuth') {

    if (isset($_SESSION['user'])) {
        echo json_encode([
            'logged' => true,
            'user' => $_SESSION['user']
        ]);
    } else {
        echo json_encode(['logged' => false]);
    }
}
elseif ($action == 'logout') {
    session_start();
    $_SESSION = [];

    session_destroy();

    echo json_encode(['success' => true]);
}
        elseif ($action == 'addClient') {
            $stmt = $pdo->prepare("INSERT INTO client (nomclient, solde) VALUES (?, ?)");
            $stmt->execute([$_POST['nomclient'], $_POST['solde']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'updateClient') {
            $stmt = $pdo->prepare("UPDATE client SET nomclient = ? WHERE num_compte = ?");
            $stmt->execute([$_POST['nomclient'], $_POST['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'deleteClient') {
            $stmt = $pdo->prepare("DELETE FROM client WHERE num_compte = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'getVersements') {
            $sql = "SELECT v.*, c.nomclient FROM versement v JOIN client c ON v.num_compte = c.num_compte ORDER BY v.num_versement DESC";
            echo json_encode($pdo->query($sql)->fetchAll());
        }
        elseif ($action == 'addVersement') {
             $action_by = $_SESSION['user']['name']; 
            $stmt = $pdo->prepare("INSERT INTO versement (num_compte, montant, action_by) VALUES (?, ?, ?)");
            $stmt->execute([$_POST['num_compte'], $_POST['montant'], $action_by]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'updateVersement') {
           $action_by = $_SESSION['user']['name']; 
            $stmt = $pdo->prepare("UPDATE versement SET montant = ?, action_by = ? WHERE num_versement = ?");
            $stmt->execute([$_POST['montant'], $action_by, $_POST['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'deleteVersement') {
            $stmt = $pdo->prepare("DELETE FROM versement WHERE num_versement = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true]);
        }
        elseif ($action == 'getAudit') {
            echo json_encode($pdo->query("SELECT * FROM audit_versement ORDER BY id DESC")->fetchAll());
        }
       
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BDA Project M2 - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" sizes="32x32" href="image/ENI.png">
    <style>
         body { font-family: 'Helvetica', sans-serif; }
        .gradient-text {
    background: linear-gradient(to right, #4F46E5, #EAB308);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 700;
    letter-spacing: 1px;
}
        .btn-gradient {
            background: linear-gradient(to right, #4F46E5, #EAB308);
        }
        .bg-soft { background-color: #f8f9fc; }
        .modal-overlay { background: rgba(0,0,0,0.2); }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <!-- LOGIN SCREEN (Desktop - 13) -->
    <div id="view-login" class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-4xl w-full flex flex-col md:flex-row items-center gap-12 bg-white p-8 rounded-3xl shadow-sm">
            <!-- Illustration Side -->
            <div class="flex-1 flex justify-center relative">
                <!-- Simple SVG Illustration mimicking the 3D assets -->
                <img src="image/computer-security.jpg" alt="Illustration" class="w-[300px] h-[300px] object-contain mx-auto">
            </div>
            <!-- Form Side -->
            <div class="flex-1 space-y-6">
                <h1 class="text-4xl font-bold text-center mb-8 gradient-text">Connexion</h1>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-blue-600 font-medium mb-1">Nom d'utilisateur</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fas fa-user"></i></span>
                            <input type="text" id="login-user" placeholder="Entrer nom utilisateur" class="w-full pl-10 pr-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                    </div>
                    <div>
                        <label class="block text-blue-600 font-medium mb-1">Mot de passe</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400"><i class="fas fa-lock"></i></span>
                            <input type="password" id="login-pass" placeholder="Entrer le mot de passe" class="w-full pl-10 pr-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                    </div>
                </div>

                <button onclick="handleLogin()"  class="w-full btn-gradient text-white font-bold py-3 rounded-lg shadow-lg hover:opacity-90 transition">
                    se connecter
                </button>
            </div>
        </div>
    </div>

    <!-- DASHBOARD (Desktop - 14, 15, 16) -->
    <div id="view-dashboard" class="hidden min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b px-6 py-3 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                <i class="fas fa-bars text-xl text-gray-600 cursor-pointer"></i>
                 <div class="w-10 h-10 rounded-full overflow-hidden border border-yellow-500">
               <img src="image/ENI.png" alt="Logo" class="w-full h-full object-cover">
             </div>
            </div>
            <div class="text-center">
                <h2 class="font-bold text-gray-800">BDA PROJET M2 IG</h2>
                <p class="text-xs text-gray-500 uppercase tracking-widest">Dashboard Admin</p>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative">
                    <i class="fas fa-bell text-gray-600 text-xl"></i>
                    <span id="count-total" class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] px-1 rounded-full">10</span> 
                </div>
                <div class="flex items-center gap-2">
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800" id="user-display-name">John Doe</p>
                        <p class="text-[10px] text-gray-500 uppercase" id ="user-display-username">Admin</p>
                    </div>
                    <i class="fas fa-user-circle text-2xl text-gray-700"></i>
                </div>
                <button onclick="logout()" class="text-red-500 text-xl hover:scale-110 transition"><i class="fas fa-sign-out-alt"></i></button>
            </div>
        </header>

        <!-- Navigation Tab -->
        <nav class="bg-white border-b flex justify-center gap-12 py-4">
            <button onclick="switchTab('client')" id="tab-client" class="text-xl font-medium transition-colors border-b-2 border-transparent pb-1">Client</button>
            <button onclick="switchTab('versement')" id="tab-versement" class="text-xl font-medium transition-colors border-b-2 border-transparent pb-1 text-gray-400">Versement</button>
            <button onclick="switchTab('audit')" id="tab-audit" class="text-xl font-medium transition-colors border-b-2 border-transparent pb-1 text-gray-400">Audit Versement</button>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            
            <!-- SECTION CLIENT -->
            <section id="sec-client" class="space-y-8 animate-fadeIn">
                <h1 class="text-4xl font-bold text-blue-600">Clients</h1>
                <!-- Form Add -->
                <div class="bg-white border rounded-xl p-6 flex flex-wrap items-center gap-4 shadow-sm">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Numero compte</label>
                        <input type="text" disabled placeholder="Généré automatique" class="w-full bg-gray-50 border p-2 rounded">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Nom client</label>
                        <input type="text" id="new-client-name" placeholder="Nom client" class="w-full border p-2 rounded focus:ring-1 focus:ring-blue-400">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Solde</label>
                        <input type="number" id="new-client-solde" placeholder="Solde initiale 0" class="w-full border p-2 rounded focus:ring-1 focus:ring-blue-400">
                    </div>
                    <button onclick="addClient()" class="bg-blue-100 text-blue-600 px-8 py-2 rounded-lg font-medium hover:bg-blue-200 mt-5">Ajouter</button>
                </div>
                <!-- Table -->
                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 p-4 border-b">
                        <h3 class="text-2xl font-bold text-blue-600">Liste des clients</h3>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-white text-gray-500 text-sm uppercase">
                            <tr>
                                <th class="px-6 py-4">numero compte</th>
                                <th class="px-6 py-4">Nom client</th>
                                <th class="px-6 py-4">Solde client</th>
                                <th class="px-6 py-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="table-clients" class="divide-y text-gray-700">
                            <!-- JS content -->
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION VERSEMENT -->
            <section id="sec-versement" class="hidden space-y-8 animate-fadeIn">
                <h1 class="text-4xl font-bold text-blue-600">Versement</h1>
                <!-- Form Add -->
                <div class="bg-white border rounded-xl p-6 flex flex-wrap items-center gap-4 shadow-sm">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Numero cheque</label>
                        <input type="text" disabled placeholder="Généré automatique" class="w-full bg-gray-50 border p-2 rounded">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Compte client</label>
                        <select id="new-v-compte" class="w-full border p-2 rounded focus:ring-1 focus:ring-blue-400">
                            <!-- Dynamic clients list -->
                        </select>
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm text-gray-600 mb-1">Montant</label>
                        <input type="number" id="new-v-montant" placeholder="Entrer montant de versement" class="w-full border p-2 rounded focus:ring-1 focus:ring-blue-400">
                    </div>
                    <button onclick="addVersement()" class="bg-blue-100 text-blue-600 px-8 py-2 rounded-lg font-medium hover:bg-blue-200 mt-5">Ajouter</button>
                </div>
                <!-- Table -->
                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 p-4 border-b">
                        <h3 class="text-2xl font-bold text-blue-600">Liste des versements</h3>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-white text-gray-500 text-sm uppercase">
                            <tr>
                                <th class="px-6 py-4">N° versement</th>
                                <th class="px-6 py-4">N° cheque</th>
                                <th class="px-6 py-4">Compte client</th>
                                <th class="px-6 py-4">Montant</th>
                                <th class="px-6 py-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="table-versements" class="divide-y text-gray-700">
                            <!-- JS content -->
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION AUDIT -->
            <section id="sec-audit" class="hidden space-y-8 animate-fadeIn">
                <h1 class="text-4xl font-bold text-blue-600">Audit versement</h1>
                
                <div class="bg-white border rounded-xl p-6 flex gap-12 shadow-sm">
                    <div class="text-xl font-bold">Nombre insertions : <span class="text-blue-600 text-3xl" id="count-insert">00</span></div>
                    <div class="text-xl font-bold">Nombre modifications : <span class="text-orange-500 text-3xl" id="count-update">00</span></div>
                    <div class="text-xl font-bold">Nombre suppressions : <span class="text-red-500 text-3xl" id="count-delete">00</span></div>
                </div>

                <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
                    <div class="bg-gray-50 p-4 border-b text-center">
                        <h3 class="text-3xl font-bold text-blue-600">Audit des opérations versement</h3>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-white text-gray-400 font-bold border-b">
                            <tr>
                                <th class="px-4 py-4">Action</th>
                                <th class="px-4 py-4">Date</th>
                                <th class="px-4 py-4">N° Versement</th>
                                <th class="px-4 py-4">N° compte</th>
                                <th class="px-4 py-4">Client</th>
                                <th class="px-4 py-4">Ancien montant</th>
                                <th class="px-4 py-4">Nouveau montant</th>
                                <th class="px-4 py-4">Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody id="table-audit" class="divide-y text-sm">
                            <!-- JS content -->
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <!-- MODALS -->
    <!-- Edit Client (Desktop - 17) -->
    <div id="modal-edit-client" class="hidden fixed inset-0 modal-overlay flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-blue-600 font-bold">Modifier Client</h3>
                <button onclick="closeModal('modal-edit-client')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
            </div>
            <div class="p-8 space-y-4">
                <div class="flex items-center gap-4">
                    <label class="w-24 text-gray-700">Nom client</label>
                    <input type="hidden" id="edit-client-id">
                    <input type="text" id="edit-client-name" class="flex-1 border p-2 rounded bg-white">
                </div>
                <div class="flex justify-between pt-6">
                    <button onclick="submitEditClient()" class="bg-blue-600 text-white px-8 py-2 rounded-md font-medium">Modifier</button>
                    <button onclick="closeModal('modal-edit-client')" class="bg-blue-50 text-blue-600 px-8 py-2 rounded-md font-medium border border-blue-200">Annuler</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Versement (Desktop - 18) -->
    <div id="modal-edit-versement" class="hidden fixed inset-0 modal-overlay flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-blue-600 font-bold">Modifier Versement</h3>
                <button onclick="closeModal('modal-edit-versement')" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
            </div>
            <div class="p-8 space-y-4">
                <div class="flex items-center gap-4">
                    <label class="w-24 text-gray-700">Montant</label>
                    <input type="hidden" id="edit-versement-id">
                    <input type="number" id="edit-versement-montant" class="flex-1 border p-2 rounded">
                </div>
                <div class="flex justify-between pt-6">
                    <button onclick="submitEditVersement()" class="bg-blue-600 text-white px-8 py-2 rounded-md font-medium">Modifier</button>
                    <button onclick="closeModal('modal-edit-versement')" class="bg-blue-50 text-blue-600 px-8 py-2 rounded-md font-medium border border-blue-200">Annuler</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 'client';
        let currentUser = null;
        
       async function logout() {
         await fetch("?action=logout");
       
         // UI reset
         document.getElementById('view-login').classList.remove('hidden');
         document.getElementById('view-dashboard').classList.add('hidden');
       }
        // Navigation
        function switchTab(tab) {
            currentTab = tab;
            document.querySelectorAll('nav button').forEach(btn => {
                btn.classList.add('text-gray-400');
                btn.classList.remove('text-blue-600', 'border-blue-600');
            });
            document.getElementById(`tab-${tab}`).classList.remove('text-gray-400');
            document.getElementById(`tab-${tab}`).classList.add('text-blue-600', 'border-blue-600');

            document.getElementById('sec-client').classList.add('hidden');
            document.getElementById('sec-versement').classList.add('hidden');
            document.getElementById('sec-audit').classList.add('hidden');
            document.getElementById(`sec-${tab}`).classList.remove('hidden');
            
            refreshData(); 
            loadAudit();
        }

        // Data Management
        async function refreshData() {
            if (currentTab === 'client') loadClients();
            if (currentTab === 'versement') {
                loadClientsForSelect();
                loadVersements();
            }
            if (currentTab === 'audit') loadAudit();
        }

        async function loadClients() {
            const res = await fetch('?action=getClients');
            const data = await res.json();
            const tbody = document.getElementById('table-clients');
            tbody.innerHTML = data.map(c => `
                <tr class="hover:bg-gray-50 border-b last:border-0">
                    <td class="px-6 py-4">${c.num_compte}</td>
                    <td class="px-6 py-4">${c.nomclient}</td>
                    <td class="px-6 py-4">${parseFloat(c.solde).toLocaleString()} Ar</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button onclick="openEditClient(${c.num_compte}, '${c.nomclient}')" class="bg-orange-100 text-orange-500 px-3 py-1 rounded text-xs font-bold hover:bg-orange-200">Modifier</button>
                        <button onclick="deleteClient(${c.num_compte})" class="bg-red-100 text-red-500 px-3 py-1 rounded text-xs font-bold hover:bg-red-200">Supprimer</button>
                    </td>
                </tr>
            `).join('');
        }

        async function loadVersements() {
            const res = await fetch('?action=getVersements');
            const data = await res.json();
            const tbody = document.getElementById('table-versements');
            tbody.innerHTML = data.map(v => `
                <tr class="hover:bg-gray-50 border-b">
                    <td class="px-6 py-4 font-bold text-gray-500">${v.num_versement}</td>
                    <td class="px-6 py-4">${v.num_cheque}</td>
                    <td class="px-6 py-4">${v.nomclient} <span class="text-blue-500">(ID :${v.num_compte})</span></td>
                    <td class="px-6 py-4 font-bold">${parseFloat(v.montant).toLocaleString()} Ar</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <button onclick="openEditVersement(${v.num_versement}, ${v.montant})" class="bg-orange-100 text-orange-500 px-3 py-1 rounded text-xs font-bold hover:bg-orange-200">Modifier</button>
                        <button onclick="deleteVersement(${v.num_versement})" class="bg-red-100 text-red-500 px-3 py-1 rounded text-xs font-bold hover:bg-red-200">Supprimer</button>
                    </td>
                </tr>
            `).join('');
        }

        async function loadAudit() {
            const res = await fetch('?action=getAudit');
            const data = await res.json();
            
            const stats = { 'INSERT': 0, 'UPDATE': 0, 'DELETE': 0 };
            const tbody = document.getElementById('table-audit');
            
            tbody.innerHTML = data.map(a => {
                stats[a.type_action]++;
                const badgeColor = a.type_action === 'INSERT' ? 'bg-blue-100 text-blue-600' : (a.type_action === 'UPDATE' ? 'bg-orange-100 text-orange-600' : 'bg-red-100 text-red-600');
                const userBadge = a.users === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600';
                
                return `
                <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><span class="px-3 py-1 rounded-md font-bold text-[10px] ${badgeColor}">${a.type_action}</span></td>
                <td class="px-4 py-3 text-gray-500 whitespace-nowrap">${new Date(a.date_operation).toLocaleString('fr-FR')}</td>
                <td class="px-4 py-3 text-center">${a.num_versement}</td>
                <td class="px-4 py-3 text-center">${a.num_compte}</td>
                <td class="px-4 py-3">${a.nomclient}</td>
                <td class="px-4 py-3 text-gray-600">${parseFloat(a.montant_ancien).toLocaleString()} Ar</td>
                <td class="px-4 py-3 font-semibold">${parseFloat(a.montant_nouv).toLocaleString()} Ar</td>
                <td class="px-4 py-3"><span class="px-4 py-1 rounded-full text-[11px] ${userBadge}">${a.users}</span></td>
                </tr>
                `;
            }).join('');
            
            const total = stats.INSERT + stats.UPDATE + stats.DELETE;
          document.getElementById('count-insert').innerText = stats.INSERT.toString().padStart(2, '0');
          document.getElementById('count-update').innerText = stats.UPDATE.toString().padStart(2, '0');
          document.getElementById('count-delete').innerText = stats.DELETE.toString().padStart(2, '0');
          document.getElementById('count-total').innerText = total.toString().padStart(2, '0');
        }
        

        async function loadClientsForSelect() {
            const res = await fetch('?action=getClients');
            const clients = await res.json();
            const select = document.getElementById('new-v-compte');
            select.innerHTML = clients.map(c => `<option value="${c.num_compte}">${c.nomclient} (ID: ${c.num_compte})</option>`).join('');
        }

        // Actions
        async function addClient() {
            const nom = document.getElementById('new-client-name').value;
            const solde = document.getElementById('new-client-solde').value || 0;
            if(!nom) return alert("Veuillez entrer un nom");

            const fd = new FormData();
            fd.append('nomclient', nom);
            fd.append('solde', solde);
            await fetch('?action=addClient', { method: 'POST', body: fd });
            document.getElementById('new-client-name').value = '';
            document.getElementById('new-client-solde').value = '';
            refreshData(); 
            loadAudit();
        }

        async function addVersement() {
            const id = document.getElementById('new-v-compte').value;
            const montant = document.getElementById('new-v-montant').value;
            if(!montant) return alert("Veuillez entrer un montant");

            const fd = new FormData();
            fd.append('num_compte', id);
            fd.append('montant', montant);
            await fetch('?action=addVersement', { method: 'POST', body: fd });
            document.getElementById('new-v-montant').value = '';
            refreshData(); 
            loadAudit();
        }

        // Modals management
        function openEditClient(id, name) {
            document.getElementById('edit-client-id').value = id;
            document.getElementById('edit-client-name').value = name;
            document.getElementById('modal-edit-client').classList.remove('hidden');
        }

        function openEditVersement(id, montant) {
            document.getElementById('edit-versement-id').value = id;
            document.getElementById('edit-versement-montant').value = montant;
            document.getElementById('modal-edit-versement').classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        async function submitEditClient() {
            const fd = new FormData();
            fd.append('id', document.getElementById('edit-client-id').value);
            fd.append('nomclient', document.getElementById('edit-client-name').value);
            await fetch('?action=updateClient', { method: 'POST', body: fd });
            closeModal('modal-edit-client');
            refreshData(); 
            loadAudit();
        }

        async function submitEditVersement() {
            const fd = new FormData();
            fd.append('id', document.getElementById('edit-versement-id').value);
            fd.append('montant', document.getElementById('edit-versement-montant').value);
            await fetch('?action=updateVersement', { method: 'POST', body: fd });
            closeModal('modal-edit-versement');
            refreshData(); 
            loadAudit();
        }

        async function deleteClient(id) {
            if(!confirm("Supprimer ce client ?")) return;
            const fd = new FormData();
            fd.append('id', id);
            await fetch('?action=deleteClient', { method: 'POST', body: fd });
            refreshData(); 
            loadAudit();
        }

        async function deleteVersement(id) {
            if(!confirm("Supprimer ce versement ?")) return;
            const fd = new FormData();
            fd.append('id', id);
            await fetch('?action=deleteVersement', { method: 'POST', body: fd });
            refreshData(); 
            loadAudit();
        }
    async function handleLogin() {
   const user = document.getElementById("login-user").value;
  const pass = document.getElementById("login-pass").value;

  const res = await fetch("?action=login", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `username=${encodeURIComponent(user)}&password=${encodeURIComponent(pass)}`,
  });

  const data = await res.json();

  if (data.success) {
    currentUser = data.user;

document.getElementById("user-display-name").innerText =
    data.user.name;
document.getElementById("user-display-username").innerText =
    data.user.username;

    document.getElementById("view-login").classList.add("hidden");
    document.getElementById("view-dashboard").classList.remove("hidden");

    refreshData(); 
    loadAudit();
  } else {
    alert("Identifiants incorrects");
  }
}

async function checkAuth() {
  const res = await fetch("?action=checkAuth");
  const data = await res.json();

  if (data.logged) {
    currentUser = data.user;

    document.getElementById("user-display-name").innerText =
        data.user.name;
    document.getElementById("user-display-username").innerText =
        data.user.username;

    document.getElementById('view-login').classList.add('hidden');
    document.getElementById('view-dashboard').classList.remove('hidden');

    refreshData(); 
    loadAudit();
  }
}
checkAuth();

    </script>
</body>
</html>