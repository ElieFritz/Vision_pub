document.addEventListener('DOMContentLoaded', function() {

    const faqItems = document.querySelectorAll('.faq-item');
    
    
    
    faqItems.forEach(item => {
    
    const question = item.querySelector('.faq-question');
    
    const answer = item.querySelector('.faq-answer');
    
    const toggleIcon = item.querySelector('.toggle-icon');
    
    
    
    // Initialisation de l'état (pour le premier item ouvert par défaut)
    
    if (item.classList.contains('open')) {
    
    answer.style.maxHeight = answer.scrollHeight + 'px';
    
    } else {
    
    answer.style.maxHeight = '0';
    
    }
    
    
    
    question.addEventListener('click', () => {
    
    const isOpen = item.classList.contains('open');
    
    
    
    // Fermer tous les autres items
    
    faqItems.forEach(otherItem => {
    
    if (otherItem !== item && otherItem.classList.contains('open')) {
    
    otherItem.classList.remove('open');
    
    otherItem.querySelector('.faq-answer').style.maxHeight = '0';
    
    otherItem.querySelector('.toggle-icon').textContent = '+';
    
    }
    
    });
    
    
    
    // Ouvrir ou fermer l'item actuel
    
    if (isOpen) {
    
    item.classList.remove('open');
    
    answer.style.maxHeight = '0';
    
    toggleIcon.textContent = '+';
    
    } else {
    
    item.classList.add('open');
    
    answer.style.maxHeight = answer.scrollHeight + 'px'; // Définir la hauteur pour l'animation
    
    toggleIcon.textContent = '-';
    
    }
    
    });
    
    });
    
    });
    
    
    
    document.addEventListener('DOMContentLoaded', function() {
    
    initializeEvaluationButton();
    
    const burgerToggle = document.querySelector('.burger-menu-toggle');
    
    const navLinks = document.querySelector('.main-header .nav-links');
    
    const dropdowns = document.querySelectorAll('.dropdown');
    
    
    // Crée le bouton burger si votre HTML ne l'inclut pas par défaut
    
    // Mais dans votre HTML fourni, il n'est pas présent, donc nous devons l'ajouter via JS
    
    // OU MIEUX, AJOUTEZ-LE MANUELLEMENT DANS VOTRE HTML COMME CECI (RECOMMANDÉ):
    
    /*
    
    <div class="header-right-elements"> // Nouveau conteneur
    
    <button class="burger-menu-toggle" aria-label="Toggle navigation">
    
    <span class="burger-icon"></span>
    
    <span class="burger-icon"></span>
    
    <span class="burger-icon"></span>
    
    </button>
    
    </div>
    
    */
    
    // Si vous ne pouvez pas modifier le HTML, vous pouvez l'ajouter via JS, mais c'est moins propre.
    
    // Pour cet exemple, je pars du principe que vous l'ajouterez manuellement.
    
    // Si vous NE POUVEZ PAS, faites-le moi savoir.
    
    
    // Gère l'ouverture/fermeture du menu burger
    
    if (burgerToggle && navLinks) {
    
    burgerToggle.addEventListener('click', function() {
    
    navLinks.classList.toggle('open');
    
    burgerToggle.classList.toggle('open');
    
    // Ferme tous les dropdowns quand le menu burger est fermé
    
    if (!navLinks.classList.contains('open')) {
    
    dropdowns.forEach(dropdown => {
    
    dropdown.classList.remove('active');
    
    });
    
    }
    
    });
    
    }
    
    
    
    // Gère l'ouverture/fermeture des dropdowns
    
    dropdowns.forEach(dropdown => {
    
    const dropdownBtn = dropdown.querySelector('.dropdown-btn');
    
    const dropdownContent = dropdown.querySelector('.dropdown-content');
    
    
    if (dropdownBtn && dropdownContent) {
    
    dropdownBtn.addEventListener('click', function(event) {
    
    event.preventDefault(); // Empêche le comportement par défaut d'un bouton si c'est un lien
    
    // Ferme les autres dropdowns ouverts
    
    dropdowns.forEach(otherDropdown => {
    
    if (otherDropdown !== dropdown && otherDropdown.classList.contains('active')) {
    
    otherDropdown.classList.remove('active');
    
    }
    
    });
    
    // Ouvre ou ferme le dropdown cliqué
    
    dropdown.classList.toggle('active');
    
    event.stopPropagation(); // Empêche l'événement de se propager au document
    
    });
    
    }
    
    });
    
    
    // Ferme les dropdowns si on clique en dehors
    
    document.addEventListener('click', function(event) {
    
    dropdowns.forEach(dropdown => {
    
    if (dropdown.classList.contains('active') && !dropdown.contains(event.target)) {
    
    dropdown.classList.remove('active');
    
    }
    
    });
    
    });
    
    
    // Fermer le menu burger quand un lien est cliqué (utile sur mobile)
    
    if (navLinks) {
    
    navLinks.querySelectorAll('a').forEach(link => {
    
    link.addEventListener('click', function() {
    
    if (navLinks.classList.contains('open')) {
    
    navLinks.classList.remove('open');
    
    if (burgerToggle) {
    
    burgerToggle.classList.remove('open');
    
    }
    
    // Ferme les dropdowns aussi
    
    dropdowns.forEach(dropdown => {
    
    dropdown.classList.remove('active');
    
    });
    
    }
    
    });
    
    });
    
    }
    
    });
    

