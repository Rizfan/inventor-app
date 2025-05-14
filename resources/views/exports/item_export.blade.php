<table>
    <thead>
        <tr>

            <th>Category</th>
            <th>Name</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Link to Manual Book</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->category->name }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->stock }}</td>
            <td>
                @if($item->status == true)
                Active
                @else
                Inactive
                @endif
            </td>
            <td>
                @if($item->manual_pdf)
                <a href="{{ asset('/uploads/manuals/'.$item->manual_pdf) }}">
                    Download
                </a>
                @else
                No Manual Book
                @endif
            </td>
            <td>{{ $item->metadata["description"] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>