function muestraDatos(o) {
	var formulario = o.form;
	if (!formulario || o.selectedIndex < 0) return;
	formulario.elements.concepto6.value = o.options[o.selectedIndex].text;
}
