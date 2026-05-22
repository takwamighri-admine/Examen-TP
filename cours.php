<?php
// views/cours.php
$pageTitle = 'Mon Espace Cours';
require 'views/partials/header.php';

// Liste de secours de vraies vidéos tech si la base de données ne contient pas de liens vidéos spécifiques
$videosMappers = [
    1 => "https://www.youtube.com/embed/KhwXscfby0U", // MVC PHP
    2 => "https://www.youtube.com/embed/8b9C_nSg_wM", // CSS Flexbox
    3 => "https://www.youtube.com/embed/378XF4Zf0yY", // JavaScript DOM
    4 => "https://www.youtube.com/embed/pSj_vP9Nn68"  // Sécurité & Sessions
];
?>

<div class="container" style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
    
    <div style="margin-bottom: 2rem;">
        <h1 style="color: var(--text); font-size: 1.8rem; margin-bottom: 0.3rem;">
            <?= htmlspecialchars($_SESSION['formation_titre'] ?? 'Espace d\'Apprentissage') ?>
        </h1>
        <p style="color: var(--muted); font-size: 0.95rem;">
            Ravi de vous revoir, <strong><?= htmlspecialchars($_SESSION['etudiant_prenom'] ?? 'Étudiant') ?></strong> ! Poursuivez votre formation.
        </p>
    </div>
    
    <div class="cours-dashboard">
        
        <aside class="dashboard-sidebar">
            <h2 class="sidebar-title">Sommaire du cours</h2>
            <nav class="dashboard-chapters">
                
                <?php 
                // Si le contrôleur a envoyé les vrais chapitres de la formation depuis la BD
                if (!empty($chapitres)): 
                    $index = 1;
                    foreach ($chapitres as $chapitre): 
                        $isActive = ($index === 1) ? 'active' : '';
                        // On attribue une vidéo réelle de notre liste selon l'index du chapitre
                        $urlVideo = $chapitre['video_url'] ?? ($videosMappers[$index] ?? "https://www.youtube.com/embed/KhwXscfby0U");
                ?>
                        <div class="chapter-nav-item <?= $isActive ?>" 
                             data-video="<?= htmlspecialchars($urlVideo) ?>" 
                             data-titre="<?= htmlspecialchars($chapitre['titre']) ?>" 
                             data-desc="<?= htmlspecialchars($chapitre['description'] ?? 'Aucune description disponible pour ce module.') ?>">
                            
                            <span class="chapter-numero" style="width:28px; height:28px; font-size:0.8rem; <?= ($index > 1) ? 'background: var(--border); color: var(--muted);' : '' ?>">
                                <?= $index ?>
                            </span>
                            <div class="chapter-info-mini">
                                <span class="titre"><?= htmlspecialchars($chapitre['titre']) ?></span>
                                <span style="display:block; font-size:0.75rem; color:var(--muted);"><?= htmlspecialchars($chapitre['duree'] ?? 'Session') ?></span>
                            </div>
                        </div>
                <?php 
                        $index++;
                    endforeach; 
                else: 
                ?>
                    <div class="chapter-nav-item active" data-video="https://www.youtube.com/embed/KhwXscfby0U" data-titre="Introduction" data-desc="Chargement du cours en cours...">
                        <span class="chapter-numero">1</span>
                        <div class="chapter-info-mini"><span class="titre">01. Introduction</span></div>
                    </div>
                <?php endif; ?>
                
            </nav>
        </aside>
        
        <main class="dashboard-content">
            
            <?php
            // On prépare le contenu du premier chapitre pour l'affichage initial par défaut
            $premierChapitreTitre = !empty($chapitres) ? $chapitres[0]['titre'] : "01. Introduction Générale";
            $premierChapitreDesc = !empty($chapitres) ? ($chapitres[0]['description'] ?? '') : "Sélectionnez un module à gauche pour démarrer votre apprentissage.";
            $premierChapitreVideo = !empty($chapitres) ? ($chapitres[0]['video_url'] ?? $videosMappers[1]) : "https://www.youtube.com/embed/KhwXscfby0U";
            ?>

            <div class="video-container" style="position: relative; width: 100%; aspect-ratio: 16/9; background: #000; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-h);">
                <iframe id="videoPlayer" 
                        width="100%" 
                        height="100%" 
                        src="<?= htmlspecialchars($premierChapitreVideo) ?>" 
                        title="Lecteur Vidéo E-Learning" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                        referrerpolicy="no-referrer-when-downgrade"
                        sandbox="allow-scripts allow-same-origin allow-presentation allow-forms"
                        allowfullscreen 
                        style="position: absolute; top:0; left:0; width:100%; height:100%; border: none;">
                </iframe>
            </div>
            
            <article class="course-text-card">
                <h3 id="courseTitle" style="margin-bottom: 1rem; color: var(--primary-d); font-size: 1.2rem;">
                    <?= htmlspecialchars($premierChapitreTitre) ?>
                </h3>
                <p id="courseDesc" style="color: var(--text); font-size: 0.95rem; margin-bottom: 1.25rem; line-height: 1.7;">
                    <?= htmlspecialchars($premierChapitreDesc) ?>
                </p>
                
                <div style="background: var(--accent-l); border-left: 4px solid var(--accent); padding: 1rem; border-radius: 0 8px 8px 0; font-size: 0.9rem; color: var(--text);">
                    <strong>💡 Conseil de l'enseignant :</strong> Suivez attentivement le déroulement de ce chapitre. Réalisez les exercices demandés avant de passer à l'étape suivante.
                </div>
            </article>
            
        </main>
        
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chapterItems = document.querySelectorAll('.chapter-nav-item');
    const videoPlayer = document.getElementById('videoPlayer');
    const courseTitle = document.getElementById('courseTitle');
    const courseDesc = document.getElementById('courseDesc');

    chapterItems.forEach(item => {
        item.addEventListener('click', function() {
            // Désactiver l'ancien item actif
            chapterItems.forEach(i => {
                i.classList.remove('active');
                const num = i.querySelector('.chapter-numero');
                if(num) {
                    num.style.background = 'var(--border)';
                    num.style.color = 'var(--muted)';
                }
            });

            // Activer l'item cliqué
            this.classList.add('active');
            const activeNum = this.querySelector('.chapter-numero');
            if(activeNum) {
                activeNum.style.background = 'linear-gradient(135deg, var(--primary), var(--primary-d))';
                activeNum.style.color = '#fff';
            }

            // Récupérer les attributs propres du chapitre de la base de données
            const nextVideo = this.getAttribute('data-video');
            const nextTitle = this.getAttribute('data-titre');
            const nextDesc = this.getAttribute('data-desc');

            // Mettre à jour l'interface
            videoPlayer.src = nextVideo;
            courseTitle.textContent = nextTitle;
            courseDesc.textContent = nextDesc;
        });
    });
});
</script>

<?php require 'views/partials/footer.php'; ?>