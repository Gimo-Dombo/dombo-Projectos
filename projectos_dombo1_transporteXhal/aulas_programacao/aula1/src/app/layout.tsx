
import "./globals.css";

import {Header} from '../components/header';
import {Metadata} from "next";


export const metadata: Metadata = {
  title: 'Aula Next JS do zero',
  description: "Aprendendo Next JS do Zero com Sujeito Programador ",
  openGraph: {
    title: 'Aprendendo Next Js no Youtube',
    description: 'Next JS do zero, a entender'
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




export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <body
        className={`antialiased`}
      >
        <Header/>

        {children}
      </body>
    </html>
  );
}
