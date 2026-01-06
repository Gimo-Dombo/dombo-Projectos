// Nullish Coalescing Operator (??)
const idade = null;
document.body.innerText = 'Sua idade é: ' + (idade ?? 'não informada');
// O operador ?? retorna o operando à direita quando o operando à esquerda é null ou undefined.

// Objectos 
const user = {
  nome: 'Gimo',
  idade: 30,
  profissao: 'Programador',
  endereco: {
    rua: 'Rua A',
    numero: 123,
    cidade: 'Cidade B'
  }
};
 

document.body.innerText = JSON.stringify( Object.values(user).join(', '));

//Desestruturação de Objetos
const { nome, idade: userIdade, profissao, endereco: { rua, numero, cidade } } = user;
document.body.innerText += `\nNome: ${nome}, Idade: ${userIdade}, Profissão: ${profissao}, Endereço: ${rua}, ${numero}, ${cidade}`;
// Desestruturação de Arrays
const numeros = [1, 2, 3, 4, 5];
const [primeiro, segundo, ...resto] = numeros;
document.body.innerText += `\nPrimeiro: ${primeiro}, Segundo: ${segundo}, Resto: ${resto.join(', ')}`;
// Spread Operator
const novoUser = { ...user, email: 'dombo1gimo@gmail.com' };
document.body.innerText += `\nNovo Usuário: ${JSON.stringify(novoUser)}`;
// Rest Operator
function somar(...numeros) {
  return numeros.reduce((acc, num) => acc + num, 0);
}
document.body.innerText += `\nSoma: ${somar(1, 2, 3, 4, 5)}`;

// Rest Operator em Arrays


const [primeiroNumero, ...outrosNumeros] = numeros;
document.body.innerText += `\nPrimeiro Número: ${primeiroNumero}, Outros Números: ${outrosNumeros.join(', ')}`;
// Template Literals
const nomeCompleto = `${nome} ${userIdade}`;
document.body.innerText += `\nNome Completo: ${nomeCompleto}`;
// Arrow Functions
const saudacao = (nome) => `Olá, ${nome}!`;
document.body.innerText += `\n${saudacao(nome)}`;f  // Classes
class Animal {
  constructor(nome, especie) {
    this.nome = nome;
    this.especie = especie;
  }

  fazerSom() {
    return `${this.nome} faz um som.`;
  }
}
class Cachorro extends Animal {
  constructor(nome) {
    super(nome, 'Cachorro');
  }

  fazerSom() {
    return `${this.nome} late.`;
  }
}   
const meuCachorro = new Cachorro('Rex');
document.body.innerText += `\n${meuCachorro.fazerSom()}`; // Rex late.

// Metodos Estáticos
const array =[1,2,3,4,5];

//const novoArray = [];

const novoArray = array.map((item) => {
  return item * 2;
}
);
document.body.innerText += `\nNovo Array: ${novoArray.join(', ')}`;
// Map, Filter e Reduce
const numerosPares = array.filter((item) => item % 2 === 0);
document.body.innerText += `\nNúmeros Pares: ${numerosPares.join(', ')}`;
const somaTotal = array.reduce((acc, item) => acc + item, 0);
document.body.innerText += `\nSoma Total: ${somaTotal}`;
// Promises

const minhaPromise = new Promise((resolve, reject) => {
  setTimeout(() => {
    const sucesso = true; // Simula sucesso ou falha
    if (sucesso) {
      resolve('Operação bem-sucedida!');
    } else {
      reject('Erro na operação.');
    }
  }, 2000);
}
);
minhaPromise
  .then((resultado) => {
    document.body.innerText += `\n${resultado}`;
  })
  .catch((erro) => {
    document.body.innerText += `\n${erro}`;
  });
// Async/Await
async function executarPromise() {
  try {
    const resultado = await minhaPromise;
    document.body.innerText += `\n${resultado}`;
  } catch (erro) {
    document.body.innerText += `\n${erro}`;
  }
}
executarPromise();

const novoarray = array.map(item =>{
  return item * 2;
})

document.innerText = JSON.stringify(novoarray);

// Template Literals
const nomes = 'Enoque, Gimo, Dombo';
const saudacaoTemplate = `Olá, ${nomes}!`;
document.body.innerText += `\n${saudacaoTemplate}`;
// Funções Assíncronas
/*async function buscarDados() {
  try {
    const response = await fetch('https://jsonplaceholder.typicode.com/posts');
    const data = await response.json();
    document.body.innerText += `\nDados: ${JSON.stringify(data.slice(0, 5))}`;
  } catch (error) {
    document.body.innerText += `\nErro ao buscar dados: ${error}`;
  }
}
buscarDados();  */
// Módulos (ES6)

// promises
const somaDoisNumeros = new Promise((resolve, reject) => {
  setTimeout(() => {
    resolve(a + b);
  }, 2000);
}
);
somaDoisNumeros
  .then((resultado) => {
    document.body.innerText += `\nSoma: ${resultado}`;
  })
  .catch((erro) => {
    document.body.innerText += `\nErro: ${erro}`;
  });
// Fetch API
fetch('https://jsonplaceholder.typicode.com/posts')
  .then(response => response.json())
  .then(data => {
    document.body.innerText += `\nPosts: ${JSON.stringify(data.slice(0, 5))}`;
  })
  .catch(error => {
    document.body.innerText += `\nErro ao buscar posts: ${error}`;
  })
  .finally(() => {
    document.body.innerText += `\nRequisição concluída.`;
  }
); 