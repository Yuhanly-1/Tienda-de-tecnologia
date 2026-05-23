document.addEventListener("DOMContentLoaded", function() {
    const categoryCircles = document.querySelectorAll(".category-circle");

    categoryCircles.forEach(circle => {
        circle.addEventListener("click", function() {
            const categoria = circle.querySelector("p").textContent;
            obtenerProductosPorCategoria(categoria);
        });
    });
});

function obtenerProductosPorCategoria(categoria) {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "obtener_productos.php?categoria=" + categoria, true);

    xhr.onload = function() {
        if (xhr.status === 200) {
            // Muestra los productos en la página actual
            document.querySelector(".productos").innerHTML = xhr.responseText;
        } else {
            console.error("Error al obtener productos: " + xhr.statusText);
        }
    };

    xhr.onerror = function() {
        console.error("Error de red al intentar obtener productos.");
    };

    xhr.send();
}
