<x-app-layout>                                   {{-- galti 1: layout missing tha --}}
    <x-slot name="header">
        <h2>My Cases</h2>
    </x-slot>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Case Number</th>               
            <th>Title</th>
            <th>Court</th>                       
            <th>Status</th>
            <th>Hearings</th>
        </tr>
        @if($cases->isEmpty())
            <tr>
                <td colspan="5">No cases found.</td>
            </tr>
        @else
            @foreach($cases as $case)
                <tr>
                    <td>{{ $case->case_number }}</td>
                    <td>{{ $case->case_title }}</td>
                    <td>{{ $case->court_name }}</td>
                    <td>{{ $case->status }}</td>
                    <td>{{ $case->hearings_count }}</td>
                </tr>                              
            @endforeach                                   
        @endif
    </table>

    {{ $cases->links() }}                       
</x-app-layout>