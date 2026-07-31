document.addEventListener('DOMContentLoaded', function () {
    /**
     * Steuerung des mobilen Menüs.
     */
    const mobileMenu = document.querySelector("#main-navigation-mobile");
    if(!mobileMenu) return;
    mobileMenu.addEventListener('show.bs.collapse', event => {
        if(event.target !== mobileMenu) return;
        document.body.classList.add("mobileNavigationOpen");
    });
    mobileMenu.addEventListener('hidden.bs.collapse', event => {
        if(event.target !== mobileMenu) return;
        document.body.classList.remove("mobileNavigationOpen");
    });
});
