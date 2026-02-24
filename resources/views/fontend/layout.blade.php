<!DOCTYPE html>
<html lang="zxx">


<head>
    @include('fontend.widgets.head')
</head>

<body>
    @include('fontend.widgets.preload')
    @include('fontend.widgets.top_menu')
    @include('fontend.widgets.header_menu')


    @yield('main_content')

    @include('fontend.widgets.footer')
    @include('fontend.widgets.search_model')
    @include('fontend.widgets.js')
</body>


</html>

