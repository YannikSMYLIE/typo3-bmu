function fpbase_focus(element) {
    element.contentEditable = true;
    element.focus();
    element.contentEditable = false;
}
