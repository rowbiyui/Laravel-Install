<x-layout title="Tree List">
    <h2>All Trees ({{ $trees->count() }})</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Species</th>
                <th>Age</th>
                <th>Height (m)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trees as $tree)
                <tr>
                    <td>{{ $tree->id }}</td>
                    <td>{{ $tree->name }}</td>
                    <td>{{ $tree->species }}</td>
                    <td>{{ $tree->age }}</td>
                    <td>{{ $tree->height }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
