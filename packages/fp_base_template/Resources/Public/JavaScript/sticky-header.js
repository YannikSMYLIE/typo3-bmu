document.addEventListener("DOMContentLoaded", (event) => {
    const header = document.querySelector('[data-fp-template="fixed-header"]');
    const content = document.querySelector('[data-fp-template="content"]');

    // add scroll event to reduce header
    if(!header) return;
    document.addEventListener('scroll', (event) => {
        fpbase_template_scroll(event, header);
    });

    // set content padding for header size on load and resize
    if(!content) return;
    addEventListener('resize', () => {
        fpbase_template_resized(header, content);
    });
    fpbase_template_resized(header, content);
});

function fpbase_template_resized(header, content) {
    header.setAttribute("data-fp-template-size", "full");
    var height = header.offsetHeight;
    header.setAttribute("data-fp-template-size", "close");
    setTimeout(() => {
        header.removeAttribute("data-fp-template-size");
    }, 1);
    content.style.paddingTop = height + "px";
}

function fpbase_template_scroll(event, header) {
    if (window.scrollY > 300) {
        header.setAttribute("data-fp-template-state", "scrolled");
    } else {
        header.setAttribute("data-fp-template-state", "");
    }
}
