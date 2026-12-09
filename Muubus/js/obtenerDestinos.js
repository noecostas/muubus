document.addEventListener('DOMContentLoaded', () => {
    const origen = document.getElementById('origen');
    const destino = document.getElementById('destino');

    // se ejecutará el siguienta código cuando el origen cambie
    origen.addEventListener('change', async () => {
        
        // vaciamos el destino
        destino.innerHTML = '';

        // creamos una respuesta con el resultado de obtener_destinos.php, pasándole el valor del origen seleccionado por el usuario
        const respuesta = await fetch(
            'obtener_destinos.php?origen=' + origen.value
        );

        // recogemos las paradas del json generado en obtener_destinos.php
        const paradas = await respuesta.json();

        // por cada parada recibida, creamos un objeto con su nombr ey su id
        paradas.forEach(parada => {
            destino.add(new Option(parada.nombre, parada.id_parada));
        })

        destino.disabled = false;
        
    })
})