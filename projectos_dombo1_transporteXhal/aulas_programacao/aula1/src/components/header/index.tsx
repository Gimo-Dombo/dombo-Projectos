import Link from "next/link";

export function Header(){
    return(
        <header className="flex px-2 py-4 bg-zinc-900 text-white ">
            <div className="flex itens-center justify-between w-full mx-auto max-w-7x1">
           <div> 
            Nextjs
           </div>
            <h1> Header do Projecto </h1>

<nav>
    <ul className="flex items-center justify-center gap-2">
        <li>
            <Link href="/">
            Home
            </Link>
        </li>


        <li>
        <Link href="/dashboard">
            Dashboard
            </Link>
        </li>

        <li>
        <Link href="/posts">
            Posts
            </Link>
        </li>

<li>
        <Link href="/test">
            Teste
            </Link>
        </li>

        

    </ul>
</nav>
            </div>
        </header>
    )
}