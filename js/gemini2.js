document.addEventListener("DOMContentLoaded", () => {
    const formIA = document.getElementById("formIA");
    const respuestaDiv = document.getElementById("respuesta-gemini");
    const consultaInput = document.getElementById("consultaIA");

    if (formIA && respuestaDiv) {
        formIA.addEventListener("submit", (e) => {
            e.preventDefault();

            const formData = new FormData();
            formData.append('consultaIA', consultaInput.value);

            // Muestra el spinner de carga
            respuestaDiv.innerHTML = `
                <div class="d-flex justify-content-center my-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
                <p class="text-center text-muted">Generando respuesta de la IA...</p>
            `;

            // Realiza la solicitud al archivo PHP
            fetch('ia_analitica.php', { // Asegúrate de que esta ruta sea correcta
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Ocurrió un error en el servidor. Estado: ' + response.status);
                }
                return response.text();
            })
            .then(data => {
                respuestaDiv.innerHTML = data;
            })
            .catch(error => {
                respuestaDiv.innerHTML = `<p class="text-danger">Ocurrió un error al conectar con el servidor.</p>`;
                console.error('Error:', error);
            });
        });
    }
});