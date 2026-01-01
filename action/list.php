<?php
require_once '../DB/connexion.php';
require_once '../DB/tache.php';
/* Suppression */
if (isset($_GET['delete'])) {
    $idDelete = (int) $_GET['delete'];
    deleteTache($idDelete);
}

/* Liste */
$taches = getTache();
?>

<div class="d-flex justify-content-center mt-4">
    <div class="card shadow-sm" style="width: 500px;"> 
        
        <div class="card-header bg-dark text-white text-center">
            <h6 class="mb-0" style="font-size: 18px;">Liste des Tâches</h6>
        </div>

        <div class="card-body p-2">
            <table class="table table-sm table-bordered text-center align-middle mb-0" style="font-size: 14px;">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($taches)) { ?>
                        <?php foreach($taches as $t){ ?>
                        <tr>
                            <td><?= htmlspecialchars($t['id']) ?></td>
                            <td><?= htmlspecialchars($t['titre']) ?></td>
                            <td><?= htmlspecialchars($t['Descriptions']) ?></td>
                            <td><?= htmlspecialchars($t['date_cre']) ?></td>
                            <td>
                                <?php if($t['Statut'] === 'terminé'){ ?>
                                    <span class="badge bg-success" style="font-size: 13px;">Terminé</span>
                                <?php } else { ?>
                                    <span class="badge bg-warning text-dark" style="font-size: 13px;">En cours</span>
                                <?php } ?>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="index.php?page=modifier&id=<?= $t['id'] ?>" 
                                       class="btn btn-warning btn-sm btn-smaller">Modifier</a>
                                    <a href="index.php?page=list&delete=<?= $t['id'] ?>" 
                                       class="btn btn-danger btn-sm btn-smaller"
                                       onclick="return confirm('Voulez-vous vraiment supprimer cette tâche ?');">Supprimer</a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-muted">Aucune tâche pour le moment.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .btn-smaller { padding: 6px 12px; font-size: 14px; border-radius: 6px; }
    td { white-space: nowrap; }
</style>
