//import { Button } from "@/components/button";

import Link from "next/link";

export interface PostProps{
    id: number;
    title: string;
    body; string;
    userId: number;
}

interface ResponseProps{
    posts: PostProps[]
}

export default async function PostsPage(){
   
    const response = await fetch('https://dummyjson.com/posts');
    const data: ResponseProps = await response.json()


    async function handleFetchPosts(){
        'use server'
        const response = await fetch('https://dummyjson.com/posts/user/${userId}', {
            cache: 'force-cache',
            next: {
                revalidate: 60
            }
        })
        const data: ResponseProps = await response.json()
    
        console.log(data.posts);
    }

    async function handleSearchUsers(formData: FormData) {
        'use server'

        const userId = formData.get('userId')

        const response = await fetch(`https://dummyjson.com/posts/user/${userId}`)
        const data: ResponseProps = await response.json()

        console.log(data);  
        
    }


    return(
        <div>
            <h1 className="text-center mt-5 mb-2 font-bold text-3xl"> Todos os Posts </h1>
       
         <button onClick={handleFetchPosts}>
            Buscar Posts 
         </button>
        

         <form action={handleSearchUsers} className="flex gap-2 my-4">

<input type="text" placeholder="ID do Usuario" className="border border-gray-200 p-2" name="userId" />
<button className="bg-blue-500 text-white p-2" type="submit"onClick={handleFetchPosts} > Buscar Usuário </button>

            </form>

            <div className="flex flex-col gap-4 mx-2">
                {data.posts.map(posts => (
                    <div key={(posts.id)} className="bg-gray-200 p-4 rounded-md">
                        <h2 className="font-bold"> {posts.title}</h2>
                        <p>{posts.body}</p>

                     <Link href={`/posts/${posts.id}`} className="text-blue-500 hover:underline"> Ver Detalhes desse post </Link>

                        </div>
                ))}
            </div>
        </div>
    )
}