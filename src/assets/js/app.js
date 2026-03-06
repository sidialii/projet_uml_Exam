// ============================================================
//  EduInscription — app.js
// ============================================================

/* ---- Modals ---- */
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('open');
}
function closeModalById(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('open');
}
function closeModal(event, id) {
    if (event.target.id === id) closeModalById(id);
}

/* ---- Toggle password visibility ---- */
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}

/* ---- Catalogue : filtre texte ---- */
function filterCards() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.formation-card').forEach(card => {
        const text = card.dataset.search || '';
        card.style.display = text.includes(query) ? '' : 'none';
    });
}

/* ---- Validation : filtres par statut ---- */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            document.querySelectorAll('#validationTable tbody tr').forEach(tr => {
                tr.style.display = (filter === 'all' || tr.dataset.statut === filter) ? '' : 'none';
            });
        });
    });

    /* Auto-dismiss alerts */
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});

/* ---- Remplir modal édition Formation ---- */
function editFormation(f) {
    document.getElementById('edit_id').value = f.id;
    document.getElementById('edit_libelle').value = f.libelle;
    document.getElementById('edit_description').value = f.description || '';
    document.getElementById('edit_etat').value = f.etat;
    if (document.getElementById('edit_dateOuverture'))
        document.getElementById('edit_dateOuverture').value = (f.dateOuverture || '').slice(0, 16);
    if (document.getElementById('edit_dateFermeture'))
        document.getElementById('edit_dateFermeture').value = (f.dateFermeture || '').slice(0, 16);
    if (document.getElementById('edit_coordinateur_id'))
        document.getElementById('edit_coordinateur_id').value = f.coordinateur_id || '';
    openModal('modalEdit');
}

/* ---- Remplir modal édition Établissement ---- */
function editEtab(e) {
    document.getElementById('etab_id').value = e.id;
    document.getElementById('etab_nom').value = e.nom;
    document.getElementById('etab_code').value = e.code;
    document.getElementById('etab_admin').value = e.admin_id || '';
    openModal('modalEdit');
}

/* ---- Upload PDF : mise à jour du label ---- */
function updateFileName(input) {
    const label = document.getElementById('fileLabel');
    if (label && input.files.length > 0) {
        label.innerHTML = `<strong>📄 ${input.files[0].name}</strong>`;
    }
}

/* ---- Drag & Drop Zone ---- */
document.addEventListener('DOMContentLoaded', () => {
    const dropZone = document.getElementById('dropZone');
    if (!dropZone) return;
    ['dragenter', 'dragover'].forEach(evt =>
        dropZone.addEventListener(evt, e => { e.preventDefault(); dropZone.style.borderColor = 'var(--accent)'; })
    );
    ['dragleave', 'drop'].forEach(evt =>
        dropZone.addEventListener(evt, e => {
            e.preventDefault();
            dropZone.style.borderColor = '';
            if (e.type === 'drop' && e.dataTransfer.files.length) {
                const input = dropZone.querySelector('.file-input');
                if (input) {
                    input.files = e.dataTransfer.files;
                    updateFileName(input);
                }
            }
        })
    );
});
