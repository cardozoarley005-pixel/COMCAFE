// js/liquidacion.js
import { buscarCaficultorPorCedula, registrarCaficultor } from './caficultores.js';

// Elementos del DOM
const txtCedula = document.getElementById('cedula');
const txtNombre = document.getElementById('nombre');
const txtFinca = document.getElementById('finca');
const selectTipoCafe = document.getElementById('tipo_cafe');
const inputSacos = document.getElementById('sacos');
const inputPesoBruto = document.getElementById('peso_bruto');
const inputTara = document.getElementById('tara');
const inputPesoNeto = document.getElementById('peso_neto');
const inputHumedad = document.getElementById('humedad');
const alertHumedad = document.getElementById('alerta-humedad');
const inputBroca = document.getElementById('broca');
const inputDefectos = document.getElementById('defectos');
const inputFactor = document.getElementById('factor');
const lblAjuste = document.getElementById('lbl_ajuste');
const lblDescuento = document.getElementById('lbl_descuento');
const lblPrecioFinal = document.getElementById('lbl_precio_final');
const lblTotalNeto = document.getElementById('lbl_total_neto');
const formCompra = document.getElementById('form-compra');
const tablaCompras = document.getElementById('tabla-compras');

// Elementos del panel de precio de la carga
const inputPrecioCarga = document.getElementById('input-precio-carga');
const btnGuardarPrecio = document.getElementById('btn-guardar-precio');

// Parámetros dinámicos (se actualizan desde la BD al cargar)
let precioBaseKg = 12500;
let factorBase = 94;
let humedadMaxima = 12.0;

// Variables numéricas del cálculo actual
let calculoActual = {
    tara: 0,
    peso_neto: 0,
    ajuste_factor: 0,
    descuento_humedad: 0,
    precio_final_kg: 12500,
    total_neto: 0
};

// 0. Inicializar parámetros y cargar historial de compras desde MySQL
document.addEventListener('DOMContentLoaded', async () => {
    await cargarParametrosDelDia();
    await cargarHistorialCompras();
    calcularLiquidacion();
});

async function cargarParametrosDelDia() {
    try {
        const res = await fetch('controladores/ParametroController.php');
        const json = await res.json();
        if (json.success && json.data) {
            const precioCarga = parseFloat(json.data.precio_carga) || 1562500;
            precioBaseKg = Math.round(precioCarga / 125);
            factorBase = parseInt(json.data.factor_base) || 94;
            humedadMaxima = parseFloat(json.data.humedad_maxima) || 12.0;

            if (inputPrecioCarga) inputPrecioCarga.value = precioCarga;

            const lblPrecioBase = document.getElementById('lbl_precio_base');
            if (lblPrecioBase) lblPrecioBase.innerText = '$' + precioBaseKg.toLocaleString('es-CO');
        }
    } catch (error) {
        console.warn('Usando parámetros por defecto:', error);
    }
}

// Actualizar precio de la carga en MySQL
if (btnGuardarPrecio) {
    btnGuardarPrecio.addEventListener('click', async () => {
        const nuevoPrecioCarga = parseFloat(inputPrecioCarga.value);
        if (!nuevoPrecioCarga || nuevoPrecioCarga <= 0) {
            alert('⚠️ Ingresa un valor válido para la carga de café.');
            return;
        }

        try {
            const res = await fetch('controladores/ParametroController.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    precio_carga: nuevoPrecioCarga,
                    factor_base: factorBase,
                    humedad_maxima: humedadMaxima
                })
            });
            const json = await res.json();

            if (json.success) {
                await cargarParametrosDelDia();
                calcularLiquidacion();
                document.getElementById('panel-precio-carga').style.display = 'none';
                alert(`✅ Precio actualizado: $${nuevoPrecioCarga.toLocaleString('es-CO')} por carga ($${precioBaseKg.toLocaleString('es-CO')}/Kg).`);
            } else {
                alert(`❌ No se pudo actualizar el precio: ${json.message}`);
            }
        } catch (error) {
            console.error('Error al actualizar precio:', error);
            alert('❌ Error de conexión con el servidor.');
        }
    });
}

function abrirFactura(datosFactura) {
    localStorage.setItem('comcafe_factura_actual', JSON.stringify(datosFactura));
    const ventana = window.open('factura.html', '_blank');
    if (!ventana || ventana.closed || typeof ventana.closed === 'undefined') {
        window.location.href = 'factura.html';
    }
}

async function cargarHistorialCompras() {
    try {
        const res = await fetch('controladores/CompraController.php');
        const json = await res.json();
        if (json.success && Array.isArray(json.data) && json.data.length > 0) {
            tablaCompras.innerHTML = '';
            json.data.forEach(compra => {
                renderizarFilaCompra({
                    id: compra.id,
                    fecha: compra.fecha_compra,
                    cedula: compra.cedula_caficultor,
                    nombre: compra.nombre_caficultor,
                    finca: compra.finca,
                    tipo_cafe: compra.tipo_cafe,
                    sacos: compra.sacos,
                    peso_bruto: compra.peso_bruto,
                    tara: compra.tara,
                    peso_neto: parseFloat(compra.peso_neto).toFixed(1),
                    humedad: compra.humedad,
                    broca: compra.broca,
                    factor: compra.factor,
                    ajuste_factor: compra.ajuste_factor,
                    descuento_humedad: compra.descuento_humedad,
                    precio_final_kg: parseFloat(compra.precio_final_kg),
                    total_neto: parseFloat(compra.total_neto)
                });
            });
        }
    } catch (error) {
        console.error('Error al cargar historial de compras:', error);
    }
}

function renderizarFilaCompra(item) {
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="padding: 10px;">${item.cedula}</td>
        <td style="padding: 10px;">${item.nombre}</td>
        <td style="padding: 10px;">${item.tipo_cafe}</td>
        <td style="padding: 10px;">${item.peso_neto} Kg</td>
        <td style="padding: 10px;">$${Number(item.precio_final_kg).toLocaleString('es-CO')}</td>
        <td style="padding: 10px; font-weight: bold; color: var(--secondary);">$${Number(item.total_neto).toLocaleString('es-CO', { maximumFractionDigits: 0 })}</td>
        <td style="padding: 10px;">
            <button type="button" class="btn btn-secondary btn-factura" style="padding: 5px 10px; font-size: 12px;">🧾 Ver / PDF</button>
        </td>
    `;
    tr.querySelector('.btn-factura').addEventListener('click', () => abrirFactura(item));
    tablaCompras.appendChild(tr);
}

// 1. Búsqueda de caficultores en MySQL
let timeoutBusqueda = null;
txtCedula.addEventListener('input', () => {
    clearTimeout(timeoutBusqueda);
    const cedulaVal = txtCedula.value.trim();

    if (!cedulaVal) {
        txtNombre.value = '';
        txtFinca.value = '';
        return;
    }

    timeoutBusqueda = setTimeout(async () => {
        const caficultor = await buscarCaficultorPorCedula(cedulaVal);
        if (caficultor) {
            const nombreCompleto = `${caficultor.nombre} ${caficultor.apellido || ''}`.trim();
            txtNombre.value = nombreCompleto;
            txtFinca.value = caficultor.finca || '';
        }
    }, 350);
});

// 2. Cálculo de Liquidación Dinámica
function calcularLiquidacion() {
    const sacos = parseFloat(inputSacos.value) || 0;
    const pesoBruto = parseFloat(inputPesoBruto.value) || 0;
    const taraTotal = sacos * 1.0;
    inputTara.value = taraTotal.toFixed(1);

    const pesoNeto = pesoBruto - taraTotal;
    const pesoNetoFinal = pesoNeto > 0 ? pesoNeto : 0;
    inputPesoNeto.value = pesoNetoFinal.toFixed(1);

    const humedad = parseFloat(inputHumedad.value) || 0;
    let descuentoHumedad = 0;
    if (humedad > humedadMaxima) {
        if (alertHumedad) alertHumedad.style.display = 'block';
        inputHumedad.classList.add('input-alert');
        descuentoHumedad = Math.round((humedad - humedadMaxima) * 150);
    } else {
        if (alertHumedad) alertHumedad.style.display = 'none';
        inputHumedad.classList.remove('input-alert');
    }

    const factor = parseFloat(inputFactor.value) || factorBase;
    const ajusteFactor = Math.round((factorBase - factor) * 100);

    lblAjuste.innerText = (ajusteFactor >= 0 ? '+$' : '-$') + Math.abs(ajusteFactor).toLocaleString('es-CO');
    lblAjuste.style.color = ajusteFactor >= 0 ? 'var(--secondary)' : 'var(--alert-warn)';

    lblDescuento.innerText = '-$' + descuentoHumedad.toLocaleString('es-CO');

    const precioFinalKg = Math.max(0, precioBaseKg + ajusteFactor - descuentoHumedad);
    lblPrecioFinal.innerText = '$' + precioFinalKg.toLocaleString('es-CO');

    const totalDinero = Math.round(pesoNetoFinal * precioFinalKg);
    lblTotalNeto.innerText = '$' + totalDinero.toLocaleString('es-CO', { maximumFractionDigits: 0 });

    calculoActual = {
        tara: taraTotal,
        peso_neto: pesoNetoFinal,
        ajuste_factor: ajusteFactor,
        descuento_humedad: descuentoHumedad,
        precio_final_kg: precioFinalKg,
        total_neto: totalDinero
    };
}

['input', 'change', 'keyup'].forEach(evento => {
    [inputSacos, inputPesoBruto, inputHumedad, inputFactor].forEach(input => {
        if (input) input.addEventListener(evento, calcularLiquidacion);
    });
});

// 3. Envío del Formulario hacia CompraController.php
formCompra.addEventListener('submit', async (e) => {
    e.preventDefault();
    calcularLiquidacion();

    const cedula = txtCedula.value.trim();
    const nombre = txtNombre.value.trim();
    const finca = txtFinca.value.trim();
    const tipoTexto = selectTipoCafe ? selectTipoCafe.options[selectTipoCafe.selectedIndex].text : 'Pergamino Seco';

    const existente = await buscarCaficultorPorCedula(cedula);
    if (!existente && cedula && nombre) {
        await registrarCaficultor({ cedula, nombre, finca });
    }

    const payload = {
        cedula,
        nombre,
        finca,
        tipo_cafe: tipoTexto,
        sacos: parseInt(inputSacos.value) || 0,
        peso_bruto: parseFloat(inputPesoBruto.value) || 0,
        tara: calculoActual.tara,
        peso_neto: calculoActual.peso_neto,
        humedad: parseFloat(inputHumedad.value) || 0,
        broca: inputBroca ? (parseFloat(inputBroca.value) || 0) : 0,
        defectos: inputDefectos ? (parseInt(inputDefectos.value) || 0) : 0,
        factor: parseInt(inputFactor.value) || factorBase,
        ajuste_factor: calculoActual.ajuste_factor,
        descuento_humedad: calculoActual.descuento_humedad,
        precio_final_kg: calculoActual.precio_final_kg,
        total_neto: calculoActual.total_neto
    };

    try {
        const res = await fetch('controladores/CompraController.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const resultado = await res.json();

        if (resultado.success) {
            abrirFactura({ id: resultado.id, ...payload });
            await cargarHistorialCompras();
            resetearFormulario();
        } else {
            alert(`❌ Error al guardar compra: ${resultado.message}`);
        }
    } catch (error) {
        console.error('Error al enviar compra:', error);
        alert('❌ Error de conexión con el servidor PHP.');
    }
});

function resetearFormulario() {
    formCompra.reset();
    calcularLiquidacion();
    txtCedula.focus();
}