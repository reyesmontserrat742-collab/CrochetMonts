// DROPDOWN
document.querySelectorAll('.dropbtn').forEach(btn => {
    btn.onclick = () => {
        btn.nextElementSibling.classList.toggle('show');
    };
});

// Cerrar dropdown si clic afuera
window.onclick = (e)=>{
    if(!e.target.matches('.dropbtn')){
        document.querySelectorAll('.dropdown-content').forEach(d=>d.classList.remove('show'));
    }
};

// CONTACTO - botón cancelar
const cancelarContacto = document.getElementById("cancelarContacto");
if(cancelarContacto){
    cancelarContacto.onclick = ()=>{
        document.getElementById("formContacto").reset();
    };
}

// RESUMEN productos
const chkProductos = document.querySelectorAll('.chk-producto');
const cantidades = document.querySelectorAll('.cantidad-producto');
const lista = document.getElementById('listaResumen');
const totalSpan = document.getElementById('totalResumen');

function actualizarResumen(){
    let total = 0;
    lista.innerHTML = "";

    chkProductos.forEach(chk=>{
        if(chk.checked){
            const id = chk.dataset.id;
            const nombre = chk.dataset.nombre;
            const precio = parseFloat(chk.dataset.precio);

            const cantInput = document.querySelector(`input[name="productos[${id}][cantidad]"]`);
            const cantidad = parseInt(cantInput.value);

            const li = document.createElement("li");
            li.textContent = `${nombre} x${cantidad}`;
            lista.appendChild(li);

            total += precio * cantidad;
        }
    });

    totalSpan.textContent = total.toFixed(2);
}

chkProductos.forEach(c => c.onchange = actualizarResumen);
cantidades.forEach(c => c.oninput = actualizarResumen);

// BOTÓN CANCELAR DE PRODUCTOS (redirige al inicio)
const btnCancelar = document.getElementById("btnCancelar");
if(btnCancelar){
    btnCancelar.onclick = () => {
        window.location.href = "/crochetmonts/index.php";
    };
}

// VALIDAR ENVÍO
const formCompra = document.getElementById("formCompra");
if(formCompra){
    formCompra.onsubmit = (e)=>{
        if(totalSpan.textContent === "0.00"){
            alert("Selecciona al menos un producto.");
            e.preventDefault();
        }

        if(!document.getElementById("aceptoTerminos").checked){
            alert("Debes aceptar los términos.");
            e.preventDefault();
        }
    };
}

