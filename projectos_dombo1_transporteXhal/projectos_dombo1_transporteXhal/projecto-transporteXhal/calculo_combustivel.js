function calcularConsumo(distancia, consumoPorKm) {
    const consumoEstimado = distancia * consumoPorKm;
    alert(`Consumo estimado: ${consumoEstimado.toFixed(2)} litros`);
}

calcularConsumo(120, 0.1); // Exemplo: 120km, 0.1 litros por km

