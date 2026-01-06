import {Metadata} from "next"

export const metadata: Metadata = {
  title: 'Home - Aula Next JS zero',
  description: "Aprendendo Next JS do Zero com Sujeito Programador ",
  openGraph: {
    title: 'Aprendendo Next Js no Youtube',
    description: 'Next JS do zero, a entender',
    images: ['https://sujeitoprogramador.com/steve.png']
  },
  robots: {
    index: true,
    follow: true,
    nocache: true,
    googleBot: {
      index: true,
      follow: true
    }
  }
}

export default function Home(){
  return(
<div>
  <h1> Pagina Inicial </h1>
</div> 
)
}
