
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
