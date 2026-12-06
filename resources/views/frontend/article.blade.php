<x-frontend-layout title="{{$article->meta_title}}" description="{{$article->meta_description}}" image="{{asset(Storage:url($article->image))}}">

    <section class="py-10">
        <div class="container space-y-8">
                <div class="grid grid-cols-3 gap-5">
                    <div class="col-span-2 space-y-4">
                        <div>
                            <span> {{$article->author->name}}</span>
                            <span> {{$article->created_at->format('d M, Y')}}</span>

                        </div>
                        <h1 class="text-2xl font-semibold border-l-4 border-(--primary) pl-2 mb-2">{{$article->title}}</h1>
                        <img src="{{asset(Storage::url($article->image))}}" alt="{{$article->title}}">
                        <div>
                            {!! $article->content !!}
                        </div>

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
