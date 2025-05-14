<table>
    <thead>
        <tr>
            <th>Transaction date</th>
            <th>Item</th>
            <th>Quantity</th>
            <th>In/Out</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->transaction_date }}</td>
            <td>{{ $transaction->item->name }}</td>
            <td>{{ $transaction->quantity }}</td>
            <td>{{ $transaction->type }}</td>
            <td>{{ $transaction->notes['notes'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>