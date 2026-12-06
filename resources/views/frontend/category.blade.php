<x-frontend-layout
:title="$category->title"
:description="$category->meta_description">

    <section class="py-10">
        <div class="container space-y-8">
                <div>
                     <h1 class="text-2xl font-semibold border-l-4 border-(--primary) pl-2 mb-2">{{ $category->title }}</h1>
                </div>



                <div class="grid grid-cols-3 gap-5">
                    <div class="col-span-2 space-y-4">
                    @foreach ($articles as $article)

                    <a href="{{route('article', $article->slug)}}" class="shadow hover:shadow-lg border border-gray-200 rounded-md overflow-hidden grid grid-cols-3 gap-4 items-center" >
                      <img class="h-[300px] w-full object-cover" src="{{asset(Storage::url($article->image))}}" alt="{{$article->title}}">
                      <div class="p-3 col-span-2 space-y-2">
                        <h2 class="text-2xl font-semibold line-clamp-2">{{$article->title}} </h2>
                        <div class="line-clamp-4">
                          {!! $article->content !!}
                        </div>
                        <span>
                            {{$article->created_at->format('d M, Y')}}
                        </span>
                      </div>
                    </a>

                    @endforeach
                </div>

                    <aside class="space-y-4">
                        @foreach ($advertises as $advertise)

                            <a class="block" href="{{$advertise->redirect_link}}" target="_blank">
                            <img src="{{asset(Storage::url($advertise->banner))}}" alt="{{$advertise->company_name}}">
                        </a>
                        @endforeach
                    </aside>

                </div>

        </div>
    </section>
</x-frontend-layout>
