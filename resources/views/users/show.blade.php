<x-layout.app title="{{$user->name}}">
    <div>
        <x-user-details :user="$user"/>
    </div>
</x-layout.app>
