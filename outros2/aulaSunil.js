const pessoa: {
  nomes:
  [{nome: "Jimo", idade: 30}, {nome:"Agnes", idade: 23}],
  
  habilidades: [PHP, JS, C++]
  
}

// Exercicios 

// Objeto JSON
let produto = {
    nome: "Camiseta",
    preco: 49.99,
    disponibilidade: true,
    categorias: ["Roupas", "Moda", "Esporte"]
};

// Convertendo para string JSON
let produtoJSON = JSON.stringify(produto);
console.log(produtoJSON);

// a seguir 2. Conversao manual de pessoa
// Conversão manual para JSON
let pessoaJSON = '{"nome":"João","idade":30,"cidade":"São Paulo"}';

// Conversão de volta para objeto JavaScript
let pessoaObj = JSON.parse(pessoaJSON);

console.log(pessoaJSON);
console.log(pessoaObj);

// a seguir 3
// Array para JSON
let frutas = ['maçã', 'banana', 'laranja'];
let frutasJSON = JSON.stringify(frutas);

// JSON para Array
let frutasArray = JSON.parse(frutasJSON);

console.log(frutasJSON);
console.log(frutasArray);

// a seguir 4 
  // Objeto para JSON
let carro = {
    modelo: 'Gol',
    ano: 2020,
    motor: {
        cilindros: 4,
        potencia: 100
    }
};
let carroJSON = JSON.stringify(carro);

// JSON para Objeto
let carroObj = JSON.parse(carroJSON);

console.log(carroJSON);
console.log(carroObj);

// a seguir 5 
let produto = {
    nome: "Celular",
    preco: 1299.99,
    descricao: "Smartphone com 128GB de memória"
};
console.log(JSON.stringify(produto));


let numerosJSON = '[1, 2, 3, 4, 5]';
let numerosArray = JSON.parse(numerosJSON);
let soma = numerosArray.reduce((acc, num) => acc + num, 0);

console.log(soma);

let obj = { dataNascimento: new Date() };
let objJSON = JSON.stringify(obj);
console.log(objJSON);

let objParsed = JSON.parse(objJSON);
console.log(objParsed); // A data será convertida para string.

