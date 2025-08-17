
<!DOCTYPE html>
<html lang="ar" dir="rtl">

    @include('front.partials.head')

  <body
    class="m-0 font-sans antialiased font-normal text-base leading-default bg-gray-50 text-slate-500">
       @include('front.partials.sidenav')


    <main
      class="ease-soft-in-out xl:mr-68.5 relative h-full max-h-screen rounded-xl transition-all duration-200">
           @include('front.partials.nav')

@yield('content')

@include('front.partials.footer')

    </main>

  </body>
   @include('front.partials.scripts')

</html>
