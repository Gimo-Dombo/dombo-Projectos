


interface PostProps{
    id: number;
    title: string;
    body; string;
    userId: number;
}

interface ResponseProps{
    posts: PostProps[]
}

export default function Formulario(){

   async function handleFetchPosts(){
    'use server'
    const response = await fetch('https://dummyjson.com/posts/user/${userId}')
    const data: ResponseProps = await response.json()

    console.log(data.posts);
   }
   
    async function handleSearchUsers(formData: FormData) {
        'use server'

        const userId = formData.get('userId')
        console.log("Testeee");  
        
    }


    return(

        <div>
            <form action={handleSearchUsers} className="flex gap-2 my-4">

<input type="text" placeholder="ID do Usuario" className="border border-gray-200 p-2" name="userId" />
<button className="bg-blue-500 text-white p-2" type="submit"onClick={handleFetchPosts} > Buscar Usuário </button>

            </form>
        </div>
    )
}