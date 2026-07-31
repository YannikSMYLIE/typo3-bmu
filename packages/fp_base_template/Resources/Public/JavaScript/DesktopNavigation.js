/**
 * MOUSE
 * Open subnavigation on mouseenter
 * Checks the collapsing of subpages for a given navItem-Level.
 * If the navItem has a collapse, it is displayed.
 * If the navItem does not have a collapse, all collapses under data-fp-parent will be closed.
 */
document.querySelectorAll('[data-fp-template="navigation-main-item"]').forEach((navItem) => {
    if(!fpbase_navigation_main_hover(navItem)) return;

    navItem.addEventListener("mouseenter", (e) => {
        const toggle = navItem.querySelector('[data-fp-toggle="collapse"]');
        if(toggle) {
            // this menu point has a collapse, so show this one (it automatically closes other collapses)
            const target = document.querySelector(toggle.getAttribute("data-bs-target"));
            fpbase_navigation_main_collapse_show(target);
        } else {
            // this menu point does not have a collapse, so hide all others on this level
            const parent = navItem.getAttribute("data-fp-parent");
            document.querySelectorAll(parent + ' .collapse').forEach((target) => {
                fpbase_navigation_main_collapse_hide(target);
            })
        }
    });
});

/**
 * GENERAL
 * Set click listener for Arrows on Collapses
 */
document.querySelectorAll('[data-fp-template="navigation-main-item"] a[data-fp-toggle="collapse"]').forEach((navItemArrow) => {
    const navItem = navItemArrow.closest('[data-fp-template="navigation-main-item"]');
    const collapse = document.querySelector(navItemArrow.getAttribute("data-bs-target"));
    if(!collapse) return;

    fpbase_navigation_main_collapse_init(collapse);
    const hover = fpbase_navigation_main_hover(navItem);

    navItemArrow.addEventListener("click", function fpbase_navigation_main_arrow_click(clickEvent) {
        if(clickEvent.pointerType === "") { // keyboard
            fpbase_navigation_main_collapse_show(collapse, true);
        } else if(!hover) { // no hover function, submenu should open / close on click
            fpbase_navigation_main_collapse_toggle(collapse, false);
        } else { // mouse etc. and hover effect (no click needed for opening)
            // No opening of parent, as it opens on mouseover.
            navItem.querySelector('a').click();
        }

        clickEvent.preventDefault();
    });
});
/**
 * GENERAL
 * Set click listener for Close Buttons
 */
document.querySelectorAll('.collapse [data-fp-template="navigation-main-close-button"]').forEach((closeButton) => {
    closeButton.addEventListener('click', (event) => {
        const collapse = closeButton.closest('.collapse');
        fpbase_navigation_main_collapse_hide(collapse, event.pointerType === "");
    });
});

/**
 * KEYBOARD
 * Checks if ESC was pressed and close collapse
 */
document.querySelectorAll('.collapse[data-fp-navigation-esc-close="true"]').forEach((collapse) => {
    collapse.addEventListener("keydown", function fpbase_navigation_main_collapse_keydown(event) {
        if (event.key !== "Escape") return;

        const closestCollapse = event.target.closest('.collapse');
        if(closestCollapse !== collapse) return;
        fpbase_navigation_main_collapse_hide(collapse, true);
    });
});

/**
 * FOCUS
 * Checks if a collapse inside the main navigation lost its focus and closes it.
 */
let lastInteractionWasKeyboard = false;
document.addEventListener("click", () => { lastInteractionWasKeyboard = false; });
document.addEventListener("keydown", () => { lastInteractionWasKeyboard = true; });
document.querySelectorAll('.collapse[data-fp-navigation-focusout-close="true"]').forEach((collapse) => {
    collapse.addEventListener("focusout", (event) => {
        if(event.relatedTarget) {
            const closest = event.relatedTarget.closest('#' + collapse.getAttribute("id"));
            if(!closest && lastInteractionWasKeyboard) {
                fpbase_navigation_main_collapse_hide(collapse, true, false);
            }
        }
    });
});

/**
 * MOUSE
 * Checks if the ouse has left the header and closes all collapsed navigations.
 * This works, because a mouseleave is also registered, if mouse is moved on elements inside, when they have no pointer events enabled
 */
document.querySelectorAll('#accordionCollapseNav > .collapse').forEach(collapse => {
    collapse.addEventListener("mouseleave", (e) => {
        fpbase_navigation_main_collapse_hide(collapse);
    });
});
const fpbaseHeader = document.querySelector('[data-fp-template="header"]');
if(fpbaseHeader) {
    fpbaseHeader.addEventListener("mouseleave", event => {
        document.querySelectorAll('#accordionCollapseNav > .collapse').forEach(collapse => {
            fpbase_navigation_main_collapse_hide(collapse);
        });
    });
}

function fpbase_navigation_main_collapse_toggle(collapse, keyboard) {
    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapse, {
        toggle: false
    });
    if(bsCollapse._isShown()) {
        fpbase_navigation_main_collapse_hide(collapse, keyboard);
    } else {
        fpbase_navigation_main_collapse_show(collapse, keyboard);
    }
}
function fpbase_navigation_main_collapse_show(collapse, keyboard) {
    keyboard = typeof(keyboard) !== "undefined" ? keyboard : false;

    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapse, {
        toggle: false
    });

    // mark trigger
    document.querySelectorAll('[data-bs-target="#' + collapse.getAttribute('id') + '"]').forEach((trigger) => {
        const item = trigger.closest('[data-fp-template="navigation-main-item"]');
        item.classList.add("collapse-open")
    });

    // open collapse
    if(keyboard || !fpbase_navigation_main_animation(collapse)) {
        collapse.classList.add("show");
        bsCollapse._addAriaAndCollapsedClass(bsCollapse._triggerArray, true);
        collapse.dispatchEvent(new Event('show.bs.collapse'));
        collapse.dispatchEvent(new Event('shown.bs.collapse'));
        if(keyboard) {
            // select first element in list
            const firstChild = collapse.querySelector('[data-fp-template="navigation-main-item"] a');
            fpbase_focus(firstChild);
        }
    } else {
        bsCollapse.show();
    }
}
function fpbase_navigation_main_collapse_hide(collapse, keyboard, jumpToSource) {
    keyboard = typeof(keyboard) !== "undefined" ? keyboard : false;
    jumpToSource = typeof(jumpToSource) !== "undefined" ? jumpToSource : true;

    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapse, {
        toggle: false
    });

    // mark trigger
    document.querySelectorAll('[data-bs-target="#' + collapse.getAttribute('id') + '"]').forEach((trigger) => {
        const item = trigger.closest('[data-fp-template="navigation-main-item"]');
        item.classList.remove("collapse-open")
    });

    // open collapse
    if(keyboard || !fpbase_navigation_main_animation(collapse)) {
        collapse.classList.remove("show");
        bsCollapse._addAriaAndCollapsedClass(bsCollapse._triggerArray, false);
        collapse.dispatchEvent(new Event('hide.bs.collapse'));
        collapse.dispatchEvent(new Event('hidden.bs.collapse'));
        if(keyboard && jumpToSource) {
            // focus on source if available
            const source = collapse.getAttribute("data-fp-source");
            if (typeof (source) !== "undefined") fpbase_focus(document.querySelector(source));
        }
    } else {
        bsCollapse.hide();
    }
}

/**
 * Initialize the collapses in the main navigation.
 * @param collapse
 */
function fpbase_navigation_main_collapse_init(collapse) {
    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapse, {
        toggle: false
    });

    /**
     * Add our custom Buttons to the Trigger Array of our collapses, so that aria-Updates are processed correctly
     */
    document.querySelectorAll('[data-fp-toggle="collapse"][data-bs-target="#' + collapse.getAttribute("id") + '"]').forEach((trigger) => {
        bsCollapse._triggerArray.push(trigger);
    });

    // ADD EVENTS FOR OPENING AND CLOSING
    /**
     * We have to add several listeners because Bootstraps Height Detection is not working correctly.
     * Bootstrap is checking the height of the element, if it was rendered - regardless of the CSS around it.
     * Overflow etc. are not used in the calculations, so that we have a full opening followed by a shrink, then scrollsbars are shown.
     * For that we calculate the real height first and set the inner element to it. Then Bootstrap calculates the height correctly.
     * @type {Element}
     */
    const firstChild = collapse.firstElementChild;
    // add opening events
    collapse.addEventListener('show.bs.collapse', event => {
        if(bsCollapse._isShown() || event.target !== event.currentTarget) return;

        // get real height and restrict inner div to that height to have a decent opening animation
        collapse.classList.add("show");
        const innerRect = firstChild.getBoundingClientRect();
        firstChild.style.height = innerRect.height + "px";
        collapse.classList.remove("show");
    });
    collapse.addEventListener('shown.bs.collapse', event => {
        firstChild.style.height = "";
    });
    // add closing events
    collapse.addEventListener('hide.bs.collapse', event => {
        if(!bsCollapse._isShown() || event.target !== event.currentTarget) return;

        // get real height and restrict inner div to that height to have a decent opening animation
        const innerRect = firstChild.getBoundingClientRect();
        firstChild.style.height = innerRect.height + "px"
    });
    // show with bootstrap
    collapse.addEventListener('hidden.bs.collapse', event => {
        firstChild.style.height = "";
    });

    // ADD EVENT FOR RECURSIVE CLOSING
    /**
     * We want to close every underlying collapse, when a collapse is closed.
     */
    collapse.addEventListener('hidden.bs.collapse', event => {
        if(event.target !== collapse) return;
        collapse.querySelectorAll('.collapse').forEach((subcollapse) => {
            const subBsCollapse = bootstrap.Collapse.getOrCreateInstance(subcollapse, {
                toggle: false
            });
            subBsCollapse.hide();
        });
    });
}

function fpbase_navigation_main_hover(navigationMainItem) {
    if(typeof navigationMainItem === "undefined") return false;
    const target = document.querySelector(navigationMainItem.getAttribute("data-fp-parent"));
    if(typeof target === "undefined" || !target) return false;
    const hover = target.getAttribute("data-fp-navigation-hover");
    return typeof hover !== "undefined" && hover === "true";
}

function fpbase_navigation_main_animation(collapse) {
    if(typeof collapse === "undefined") return false;
    const animation = collapse.getAttribute("data-fp-navigation-animation");
    return typeof animation !== "undefined" && animation === "true";
}
