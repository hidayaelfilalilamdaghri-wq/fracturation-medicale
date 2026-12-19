<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fracturation Medicale - 10 modules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f7f9; }
        .navbar-med { background: linear-gradient(90deg, #0f5c6e, #19829c); }
        .nav-pills .nav-link.active { background: #fff !important; color: #0f5c6e !important; font-weight: 600; }
        .card { border: 0; border-radius: 12px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-med mb-4">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="/">Fracturation Medicale</a>
        <div class="nav nav-pills flex-wrap gap-1">
            <button class="nav-link text-white active" data-bs-toggle="tab" data-bs-target="#tab-patients" type="button">Patients</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-medecins" type="button">Medecins</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-prestations" type="button">Prestations</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-consultations" type="button">Consultations</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-assurances" type="button">Assurances</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-couvertures" type="button">Couvertures</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-factures" type="button">Factures</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-lignes" type="button">Lignes</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-paiements" type="button">Paiements</button>
            <button class="nav-link text-white" data-bs-toggle="tab" data-bs-target="#tab-remboursements" type="button">Remboursements</button>
        </div>
    </div>
</nav>
<div class="container-fluid px-4 pb-5">
    <div id="alertBox" class="alert d-none" role="alert"></div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-patients">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="patientForm" class="row g-2">
                <div class="col-md-2"><input class="form-control" id="p_nom" placeholder="Nom" required></div>
                <div class="col-md-2"><input class="form-control" id="p_prenom" placeholder="Prenom" required></div>
                <div class="col-md-2"><input class="form-control" id="p_cin" placeholder="CIN" required></div>
                <div class="col-md-2"><input class="form-control" id="p_telephone" placeholder="Tel"></div>
                <div class="col-md-2"><input class="form-control" id="p_email" placeholder="Email"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Nom</th><th>Prenom</th><th>CIN</th><th>Tel</th><th>Action</th></tr></thead><tbody id="patientsTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-medecins">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="medecinForm" class="row g-2">
                <div class="col-md-3"><input class="form-control" id="m_nom" placeholder="Nom" required></div>
                <div class="col-md-3"><input class="form-control" id="m_prenom" placeholder="Prenom" required></div>
                <div class="col-md-4"><input class="form-control" id="m_specialite" placeholder="Specialite" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Nom</th><th>Prenom</th><th>Specialite</th><th>Action</th></tr></thead><tbody id="medecinsTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-prestations">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="prestationForm" class="row g-2">
                <div class="col-md-3"><input class="form-control" id="pr_libelle" placeholder="Libelle" required></div>
                <div class="col-md-5"><input class="form-control" id="pr_description" placeholder="Description"></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="pr_tarif" placeholder="Tarif" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Libelle</th><th>Description</th><th>Tarif</th><th>Action</th></tr></thead><tbody id="prestationsTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-consultations">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="consultationForm" class="row g-2">
                <div class="col-md-3"><select class="form-select" id="c_patient_id" required></select></div>
                <div class="col-md-3"><select class="form-select" id="c_medecin_id" required></select></div>
                <div class="col-md-2"><input type="date" class="form-control" id="c_date" required></div>
                <div class="col-md-2"><input class="form-control" id="c_motif" placeholder="Motif" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Patient</th><th>Medecin</th><th>Date</th><th>Motif</th><th>Action</th></tr></thead><tbody id="consultationsTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-assurances">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="assuranceForm" class="row g-2">
                <div class="col-md-3"><input class="form-control" id="a_nom" placeholder="Nom" required></div>
                <div class="col-md-3"><input class="form-control" id="a_telephone" placeholder="Tel"></div>
                <div class="col-md-2"><input class="form-control" id="a_email" placeholder="Email"></div>
                <div class="col-md-2"><input type="number" class="form-control" id="a_taux" placeholder="Taux %" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Nom</th><th>Tel</th><th>Email</th><th>Taux</th><th>Action</th></tr></thead><tbody id="assurancesTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-couvertures">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="couvertureForm" class="row g-2">
                <div class="col-md-2"><select class="form-select" id="co_patient_id" required></select></div>
                <div class="col-md-2"><select class="form-select" id="co_assurance_id" required></select></div>
                <div class="col-md-2"><input class="form-control" id="co_police" placeholder="Police" required></div>
                <div class="col-md-2"><input type="date" class="form-control" id="co_debut" required></div>
                <div class="col-md-2"><input type="date" class="form-control" id="co_fin" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Patient</th><th>Assurance</th><th>Police</th><th>Debut</th><th>Fin</th><th>Action</th></tr></thead><tbody id="couverturesTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-factures">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="factureForm" class="row g-2">
                <div class="col-md-2"><select class="form-select" id="f_patient_id" required></select></div>
                <div class="col-md-2"><select class="form-select" id="f_consultation_id" required></select></div>
                <div class="col-md-2"><input class="form-control" id="f_numero" placeholder="N° Facture" required></div>
                <div class="col-md-2"><input type="date" class="form-control" id="f_date" required></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="f_montant" placeholder="Montant" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Creer</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>N°</th><th>Patient</th><th>Consult.</th><th>Montant</th><th>Statut</th><th>Action</th></tr></thead><tbody id="facturesTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-lignes">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="ligneForm" class="row g-2">
                <div class="col-md-3"><select class="form-select" id="l_facture_id" required></select></div>
                <div class="col-md-3"><select class="form-select" id="l_prestation_id" required></select></div>
                <div class="col-md-2"><input type="number" class="form-control" id="l_quantite" value="1" min="1" required></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="l_prix" placeholder="Prix" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Facture</th><th>Prestation</th><th>Qte</th><th>Prix</th><th>Montant</th><th>Action</th></tr></thead><tbody id="lignesTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-paiements">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="paiementForm" class="row g-2">
                <div class="col-md-3"><select class="form-select" id="pa_facture_id" required></select></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="pa_montant" placeholder="Montant" required></div>
                <div class="col-md-3"><input type="date" class="form-control" id="pa_date" required></div>
                <div class="col-md-2"><input class="form-control" id="pa_mode" value="especes" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Facture</th><th>Montant</th><th>Date</th><th>Mode</th><th>Action</th></tr></thead><tbody id="paiementsTable"></tbody></table></div>
        </div>
        <div class="tab-pane fade" id="tab-remboursements">
            <div class="card shadow-sm mb-3"><div class="card-body"><form id="remboursementForm" class="row g-2">
                <div class="col-md-2"><select class="form-select" id="r_facture_id" required></select></div>
                <div class="col-md-2"><select class="form-select" id="r_assurance_id" required></select></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="r_demande" placeholder="Demande" required></div>
                <div class="col-md-2"><input type="number" step="0.01" class="form-control" id="r_rembourse" placeholder="Rembourse" required></div>
                <div class="col-md-2"><input class="form-control" id="r_statut" value="valide" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Ajouter</button></div>
            </form></div></div>
            <div class="card shadow-sm"><table class="table table-striped mb-0"><thead><tr><th>ID</th><th>Facture</th><th>Assurance</th><th>Demande</th><th>Rembourse</th><th>Statut</th><th>Action</th></tr></thead><tbody id="remboursementsTable"></tbody></table></div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const API = 'http://127.0.0.1:8000/api';
const showAlert = (msg, type='success') => { alertBox.className = `alert alert-${type}`; alertBox.textContent = msg; setTimeout(() => alertBox.classList.add('d-none'), 3500); };
const api = async (path, opts={}) => {
    const res = await fetch(`${API}/${path}`, { headers: {'Content-Type':'application/json','Accept':'application/json'}, ...opts });
    const data = await res.json();
    if (!res.ok) throw new Error(JSON.stringify(data.errors || data.message || data));
    return data;
};
const delRow = async (res, id) => { if (!confirm('Supprimer ?')) return; await api(`${res}/${id}`, {method:'DELETE'}); showAlert('Supprime','warning'); loadAll(); };
async function loadAll() {
    const [patients, medecins, prestations, consultations, assurances, couvertures, factures, lignes, paiements, remboursements] = await Promise.all([
        api('patients'), api('medecins'), api('prestations'), api('consultations'), api('assurances'),
        api('couvertures-patient'), api('factures'), api('lignes-facture'), api('paiements'), api('remboursements')
    ]);
    patientsTable.innerHTML = patients.map(p => `<tr><td>${p.id}</td><td>${p.nom}</td><td>${p.prenom}</td><td>${p.cin}</td><td>${p.telephone??''}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('patients',${p.id})">Suppr.</button></td></tr>`).join('');
    medecinsTable.innerHTML = medecins.map(m => `<tr><td>${m.id}</td><td>${m.nom}</td><td>${m.prenom}</td><td>${m.specialite}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('medecins',${m.id})">Suppr.</button></td></tr>`).join('');
    prestationsTable.innerHTML = prestations.map(pr => `<tr><td>${pr.id}</td><td>${pr.libelle}</td><td>${pr.description??''}</td><td>${pr.tarif}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('prestations',${pr.id})">Suppr.</button></td></tr>`).join('');
    consultationsTable.innerHTML = consultations.map(c => `<tr><td>${c.id}</td><td>${c.patient_id}</td><td>${c.medecin_id}</td><td>${c.date_consultation}</td><td>${c.motif}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('consultations',${c.id})">Suppr.</button></td></tr>`).join('');
    assurancesTable.innerHTML = assurances.map(a => `<tr><td>${a.id}</td><td>${a.nom}</td><td>${a.telephone??''}</td><td>${a.email??''}</td><td>${a.taux_couverture}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('assurances',${a.id})">Suppr.</button></td></tr>`).join('');
    couverturesTable.innerHTML = couvertures.map(co => `<tr><td>${co.id}</td><td>${co.patient_id}</td><td>${co.assurance_id}</td><td>${co.numero_police}</td><td>${co.date_debut}</td><td>${co.date_fin}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('couvertures-patient',${co.id})">Suppr.</button></td></tr>`).join('');
    facturesTable.innerHTML = factures.map(f => `<tr><td>${f.id}</td><td>${f.numero_facture}</td><td>${f.patient_id}</td><td>${f.consultation_id}</td><td>${f.montant_total}</td><td>${f.statut}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('factures',${f.id})">Suppr.</button></td></tr>`).join('');
    lignesTable.innerHTML = lignes.map(l => `<tr><td>${l.id}</td><td>${l.facture_id}</td><td>${l.prestation_id}</td><td>${l.quantite}</td><td>${l.prix_unitaire}</td><td>${l.montant_ligne??''}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('lignes-facture',${l.id})">Suppr.</button></td></tr>`).join('');
    paiementsTable.innerHTML = paiements.map(pa => `<tr><td>${pa.id}</td><td>${pa.facture_id}</td><td>${pa.montant}</td><td>${pa.date_paiement}</td><td>${pa.mode_paiement}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('paiements',${pa.id})">Suppr.</button></td></tr>`).join('');
    remboursementsTable.innerHTML = remboursements.map(r => `<tr><td>${r.id}</td><td>${r.facture_id}</td><td>${r.assurance_id}</td><td>${r.montant_demande}</td><td>${r.montant_rembourse}</td><td>${r.statut}</td><td><button class="btn btn-sm btn-outline-danger" onclick="delRow('remboursements',${r.id})">Suppr.</button></td></tr>`).join('');
    const fill = (els, items, fn) => els.forEach(el => el.innerHTML = '<option value="">-- Choisir --</option>' + items.map(i => `<option value="${i.id}">${fn(i)}</option>`).join(''));
    fill([c_patient_id, co_patient_id, f_patient_id], patients, p => `#${p.id} ${p.nom} ${p.prenom}`);
    fill([c_medecin_id], medecins, m => `#${m.id} ${m.nom}`);
    fill([co_assurance_id, r_assurance_id], assurances, a => `#${a.id} ${a.nom}`);
    fill([f_consultation_id], consultations, c => `#${c.id} (${c.date_consultation})`);
    fill([l_facture_id, pa_facture_id, r_facture_id], factures, f => `#${f.id} ${f.numero_facture}`);
    fill([l_prestation_id], prestations, pr => `#${pr.id} ${pr.libelle}`);
}
const bind = (id, fn) => document.getElementById(id).addEventListener('submit', async e => {
    e.preventDefault();
    try { await fn(); e.target.reset(); showAlert('Enregistre'); loadAll(); } catch(err) { showAlert(err.message,'danger'); }
});
bind('patientForm', () => api('patients',{method:'POST',body:JSON.stringify({nom:p_nom.value,prenom:p_prenom.value,cin:p_cin.value,telephone:p_telephone.value,email:p_email.value})}));
bind('medecinForm', () => api('medecins',{method:'POST',body:JSON.stringify({nom:m_nom.value,prenom:m_prenom.value,specialite:m_specialite.value})}));
bind('prestationForm', () => api('prestations',{method:'POST',body:JSON.stringify({libelle:pr_libelle.value,description:pr_description.value,tarif:Number(pr_tarif.value)})}));
bind('consultationForm', () => api('consultations',{method:'POST',body:JSON.stringify({patient_id:Number(c_patient_id.value),medecin_id:Number(c_medecin_id.value),date_consultation:c_date.value,motif:c_motif.value})}));
bind('assuranceForm', () => api('assurances',{method:'POST',body:JSON.stringify({nom:a_nom.value,telephone:a_telephone.value,email:a_email.value,taux_couverture:Number(a_taux.value)})}));
bind('couvertureForm', () => api('couvertures-patient',{method:'POST',body:JSON.stringify({patient_id:Number(co_patient_id.value),assurance_id:Number(co_assurance_id.value),numero_police:co_police.value,date_debut:co_debut.value,date_fin:co_fin.value})}));
bind('factureForm', () => api('factures',{method:'POST',body:JSON.stringify({patient_id:Number(f_patient_id.value),consultation_id:Number(f_consultation_id.value),numero_facture:f_numero.value,date_facture:f_date.value,montant_total:Number(f_montant.value),statut:'en_attente'})}));
bind('ligneForm', () => api('lignes-facture',{method:'POST',body:JSON.stringify({facture_id:Number(l_facture_id.value),prestation_id:Number(l_prestation_id.value),quantite:Number(l_quantite.value),prix_unitaire:Number(l_prix.value)})}));
bind('paiementForm', () => api('paiements',{method:'POST',body:JSON.stringify({facture_id:Number(pa_facture_id.value),montant:Number(pa_montant.value),date_paiement:pa_date.value,mode_paiement:pa_mode.value})}));
bind('remboursementForm', () => api('remboursements',{method:'POST',body:JSON.stringify({facture_id:Number(r_facture_id.value),assurance_id:Number(r_assurance_id.value),montant_demande:Number(r_demande.value),montant_rembourse:Number(r_rembourse.value),statut:r_statut.value})}));
loadAll();
</script>
</body>
</html>
