document.addEventListener('DOMContentLoaded', async () => {
    // DATA RECOVERY
    const responseProjects = await fetch('/api/projects/getProjects.php');
    const projects = await responseProjects.json();
    // CONTAINERS RECOVERY
    const containerProjects = document.getElementById('projects-list');

    for (const project of projects) {
        // RECUPERATION DES TOUTES LES MOBILISATIONS DU PROJET
        const formData = new FormData();
        formData.append('project', project.id);
        const responseMobilizations = await fetch('/api/mobilizations/getMobilizations.php', {
            method: 'POST',
            body: formData
        });
        const mobilizations = await responseMobilizations.json();

        // AFFICHAGE DU PROJET
        containerProjects.innerHTML += `
        <li>
            <article class="card">
                <div class="card-title">
                    <h3>${project.name}</h3>
                </div>
                <a href="${project.link}" target="_blank" rel="nofollow noopener" class="button-tertiary">Repository du projet</a>
                <p class="card-description">${project.description}</p>
                <ul class="skills" id="project-skills-${project.id}"></ul>
            </article>
        </li>
        `;

        // AFFICHAGE DES MOBILISATIONS
        mobilizations.forEach(mobilization => {
            document.getElementById(`project-skills-${project.id}`).innerHTML += `
                <li class="skill">${mobilization.skill_name}</li>
            `;
        });
    }
})