// js/caficultores.js

export async function buscarCaficultorPorCedula(cedula) {
    if (!cedula) return null;
    try {
        const response = await fetch(`controladores/CaficultorController.php?cedula=${encodeURIComponent(cedula)}`);
        if (!response.ok) return null;
        const resultado = await response.json();
        return resultado.success ? resultado.data : null;
    } catch (error) {
        console.error('Error al consultar caficultor:', error);
        return null;
    }
}

export async function registrarCaficultor(datos) {
    try {
        const response = await fetch('controladores/CaficultorController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });
        return await response.json();
    } catch (error) {
        console.error('Error al registrar caficultor:', error);
        return { success: false, message: 'Error de conexión con el servidor' };
    }
}