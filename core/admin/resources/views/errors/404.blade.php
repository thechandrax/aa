   <!DOCTYPE html>
   <html lang="en">

   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>500 Internal Server Error</title>
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
   </head>

   <body class="bg-gray-900 text-white min-h-screen flex items-center justify-center px-6">
       <main>
           <!-- 404 section start -->
           <section data-bg-src="/assets/client/media/images/notFound.png"
               class="min-h-screen flex-center section-py bg-center bg-cover">
               <div class="container text-center text-white">
                   <h1
                       class="xl:text-[262px] lg:text-[240px] md:text-[200px] sm:text-[160px] text-[100px] font-poppins font-bold">
                       404</h1>
                   <h2 class="text-57 gap-mb-40">{{ __('Oops, Something Went Wrong !') }}</h2>
                   <a href="/"
                       class="btn bg-slate-400 hover:bg-brown-300 text-white hover:text-slate-900 inline-flex items-center gap-2">
                       Back to Home
                       <i class="ph ph-arrow-circle-right icon-24"></i>
                   </a>
               </div>
           </section>
           <!-- 404 section end -->
       </main>
   </body>

   </html>
