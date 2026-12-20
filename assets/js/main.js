
document.addEventListener('DOMContentLoaded', function(){
    const menuOpen = document.getElementById('menuOpen');
    const menuClose = document.getElementById('menuClose');
    const flexbox = document.getElementById('flexbox');
    const overlay = document.getElementById('sltOverlay');

    if(!menuOpen || !menuClose || !flexbox || !overlay){
        return;
    }

    function openMenu(){
        flexbox.classList.add('active');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu(){
        flexbox.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    menuOpen.addEventListener('click', openMenu);
    menuClose.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape'){
            closeMenu();
        }
    });
});


const images = document.querySelectorAll('[data-src]');
if(images.length > 0){
    function preloadImage(e){
        let t = e.getAttribute('data-src');
        t && (e.src = t);
    }

    const imgOptions = {
        threshold: 0,
        rootMargin: '0px 0px -150px 0px'
    };

    imgObserver = new IntersectionObserver(((e,t) => {
        e.forEach((e => {
            e.isIntersecting && (preloadImage(e.target), t.unobserve(e.target));
        }));
    }), imgOptions);

    images.forEach((e => {
        imgObserver.observe(e);
    }));
}