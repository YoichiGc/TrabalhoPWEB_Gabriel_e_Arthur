<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relatório de Empréstimos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #666;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .header {
            margin-bottom: 20px;
        }
        .date {
            text-align: right;
            color: #666;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
        }
        .ativo { background-color: #28a745; color: white; }
        .devolvido { background-color: #17a2b8; color: white; }
        .atrasado { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📚 Relatório de Empréstimos</h1>
        <p class="date">Data: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Data Empréstimo</th>
                <th>Data Prevista</th>
                <th>Data Devolução</th>
                <th>Quantidade Livros</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($emprestimos as $emprestimo)
            <tr>
                <td>{{ $emprestimo->id }}</td>
                <td>{{ $emprestimo->client->name }}</td>
                <td>{{ $emprestimo->data_emprestimo->format('d/m/Y') }}</td>
                <td>{{ $emprestimo->data_prevista_devolucao->format('d/m/Y') }}</td>
                <td>{{ $emprestimo->data_devolucao ? $emprestimo->data_devolucao->format('d/m/Y') : 'Não devolvido' }}</td>
                <td>{{ $emprestimo->books->count() }}</td>
                <td>
                    @if($emprestimo->status == 'ativo')
                        <span class="badge ativo">Ativo</span>
                    @elseif($emprestimo->status == 'devolvido')
                        <span class="badge devolvido">Devolvido</span>
                    @else
                        <span class="badge atrasado">Atrasado</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align: right; font-weight: bold;">Total de Empréstimos:</td>
                <td style="font-weight: bold;">{{ $emprestimos->count() }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

