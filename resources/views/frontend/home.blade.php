<x-frontend-layout title="Home">

     <section>
        <div class="container py-8">
            <div class="shadow-lg p-4 rounded-2xl">
                <a href="{{route('article',$article->slug)}}">
                    <h1 class="text-4xl font-bold mb-4">{{ $article->title }}</h1>
                    <img src="{{ asset(Storage::url($article->image)) }}" alt="{{ $article->title }}">
                </a>
            </div>
        </div>
    </section>

    <section class="py-10">
        <div class="container space-y-4">
                @foreach ($categories as $category)
                @php
                    $articles=$category->articles()->latest('id')->limit(8)->get();
                @endphp
                <div>
                     <h2 class="text-2xl font-semibold border-l-4 border-(--primary) pl-2 mb-2">{{ $category->title }}</h2>
                </div>

                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
                    @foreach ($articles as $article)

                    <a href="{{route('article',$article->slug)}}" class="block shadow rounded-xl overflow-hidden" >
                      <img class="h-[200px] w-full object-cover" src="{{asset(Storage::url($article->image))}}" alt="{{$article->title}}">
                      <div class="p-3">
                        <h2 class="text-xl font-semibold line-clamp-1">{{$article->title}} </h2>
                        <div class="line-clamp-2">
                          {!! $article->content !!}

                        </div>
                      </div>
                    </a>

                    @endforeach
                </div>

                @endforeach


        </div>
    </section>
</x-frontend-layout>
