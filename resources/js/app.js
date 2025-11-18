/**
 * Lógica Vanilla JavaScript para mejorar la UX.
 * Implementa un modal de confirmación personalizado para reemplazar el confirm() nativo del navegador.
 */

document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    
    // 1. Crear el HTML del Modal
    const modalHTML = `
        <div id="deleteModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 hidden items-center justify-center z-50 transition-opacity duration-300">
            <div class="bg-white rounded-xl shadow-2xl p-6 w-11/12 max-w-md transform scale-95 transition-transform duration-300">
                <h3 class="text-xl font-bold text-red-600 mb-4 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Confirmar Eliminación
                </h3>
                <p class="text-gray-700 mb-6">
                    ¿Estás seguro de que deseas eliminar este registro? Esta acción es irreversible.
                </p>
                <div class="flex justify-end space-x-3">
                    <button id="cancelButton" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-150">
                        Cancelar
                    </button>
                    <button id="confirmDeleteButton" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-150">
                        Sí, Eliminar
                    </button>
                </div>
            </div>
        </div>
    `;

    // Añadir el modal al body
    body.insertAdjacentHTML('beforeend', modalHTML);

    const deleteModal = document.getElementById('deleteModal');
    const cancelButton = document.getElementById('cancelButton');
    const confirmDeleteButton = document.getElementById('confirmDeleteButton');
    let targetForm = null;

    // 2. Manejar la apertura del modal al hacer clic en un botón de eliminar
    body.addEventListener('click', (e) => {
        // Buscamos el botón con la clase 'delete-button'
        const deleteButton = e.target.closest('.delete-button');
        if (deleteButton) {
            e.preventDefault();
            
            // Almacenamos el formulario más cercano
            targetForm = deleteButton.closest('form');
            
            // Mostrar el modal (hacerlo visible)
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        }
    });

    // 3. Manejar la acción de Confirmar
    confirmDeleteButton.addEventListener('click', () => {
        if (targetForm) {
            // Si el usuario confirma, enviamos el formulario DELETE
            targetForm.submit();
        }
        // Ocultar modal
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        targetForm = null; // Limpiamos la referencia
    });

    // 4. Manejar la acción de Cancelar (cerrar modal)
    cancelButton.addEventListener('click', () => {
        targetForm = null; 
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
    });

    // 5. Opcional: Cerrar modal al hacer clic fuera
    deleteModal.addEventListener('click', (e) => {
        if (e.target === deleteModal) {
            targetForm = null; 
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        }
    });
});