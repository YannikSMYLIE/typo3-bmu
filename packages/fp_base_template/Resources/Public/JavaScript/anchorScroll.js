/**
 * Checks for all anchor links and scroll to target.
 * Also sets the focus to the target.
 */
document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((anchor) => {
    // scroll to target on click
    anchor.addEventListener("click", (event) => {
        scrollToTarget(anchor, event.pointerType === "");
        event.preventDefault();
    });

    if(anchor.getAttribute("data-fp-template") === "tab-anchor") {
        anchor.addEventListener("focus", (event) => {
            scrollToTarget(anchor, true);
        });
    }
});

function scrollToTarget(anchor, keyboard) {
    keyboard = typeof(keyboard) !== "undefined" ? keyboard : false;
    try {

        // get target
        const domElement = document.querySelector(anchor.getAttribute("href"));
        const domElementRect = domElement.getBoundingClientRect();
        // get header height
        const header = document.querySelector('[data-fp-template="fixed-header"]');
        let fixedHeaderHeight = header ? header.getBoundingClientRect().height : 0;

        // calculate y position of scroll
        const scrollToY = Math.max(0, domElementRect.top + document.documentElement.scrollTop - fixedHeaderHeight - 20);

        // perform actual scroll
        const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if(prefersReducedMotion) {
            window.scrollTo({ top: scrollToY, behavior: 'instant' });
        } else {
            window.scrollTo({ top: scrollToY, behavior: 'smooth' });
        }

        // set focus on target element if clicked by keyboard
        if(keyboard) {
            fpbase_focus(domElement);
        }
        return false;
    } catch(e) {
    }
}
