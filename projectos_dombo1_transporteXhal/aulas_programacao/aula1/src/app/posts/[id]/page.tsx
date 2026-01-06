import { Suspense } from "react";
import { PostProps } from "../page";
import { PostInfo } from "./_components/post";

export default async function DetailPost({
    params
}: {
    params: Promise<{ id: string }>
}){

  const { id } = await params;  
    
  await new Promise((resolve) => setTimeout(resolve, 4000))
  
  const response = await fetch(`https://dummyjson.com/posts/${id}`)
  const data: PostProps = await response.json()

    return(
        <div>
            <h1 className="text-4xl font-bold text-center"> Detalhes do post: {id} </h1>

            <h2> {data.title} </h2>
            <p> {data.body} </p>
            <p> ID do Usuario: {data.userId} </p>
            <p> ID do Post: {data.id} </p>

<Suspense fallback={<p> Carregando Informações do Post... </p>}>
            <PostInfo id={id}/>

            </Suspense>
        </div>
    )
}