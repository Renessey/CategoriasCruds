<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>

    <style>
        /* ======= RESET ======= */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ======= Cores ======= */
        :root {
            --bg: #2b2b2b;
            --card-bg: #ffffff;
            --primary: #4c6ef5;
            --primary-hover: #3b5bdb;
            --warning: #f1c40f;
            --danger: #e03131;
            --danger-hover: #c92a2a;
            --text: #2a2d3e;
            --radius: 10px;
        }

        body {
            font-family: "Inter", Arial, sans-serif;
            background: var(--bg);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 3rem;
            color: var(--text);
        }

        /* ======= CARD ÚNICO ======= */
        .main-card {
            background: var(--card-bg);
            width: 750px;
            max-width: 95%;
            padding: 2rem;
            border-radius: var(--radius);
            box-shadow: 0 8px 22px rgba(0,0,0,0.15);
            animation: fadeIn .5s ease;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.4rem;
        }

        h1 {
            font-size: 1.7rem;
            font-weight: 700;
        }

        /* ======= Status ======= */
        .status {
            background: #d8f8e3;
            border-left: 6px solid #2ecc71;
            padding: .8rem 1rem;
            border-radius: var(--radius);
            margin-bottom: 1.2rem;
            color: #1d8a4b;
            font-weight: 600;
            animation: fadeIn .4s ease;
        }

        /* ======= Botões ======= */
        .button {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1rem;
            border-radius: var(--radius);
            font-size: 0.90rem;
            font-weight: 600;
            color: #fff;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .button-primary {
            background: var(--primary);
        }
        .button-primary:hover {
            background: var(--primary-hover);
        }

        .button-edit {
            background: var(--warning);
            color: #4d3d00;
        }

        .button-delete {
            background: var(--danger);
        }
        .button-delete:hover {
            background: var(--danger-hover);
        }

        /* ======= TABELA ======= */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0.5rem;
        }

        thead th {
            text-align: left;
            padding: 12px 8px;
            color: #4a4f63;
            font-weight: 700;
            border-bottom: 3px solid #eef0f6;
            background: #f7f8fc;
        }

        tbody td {
            padding: 12px 8px;
            border-bottom: 1px solid #ececf3;
            color: #555;
            font-size: 0.92rem;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #f5f7ff;
            transform: scale(1.001);
        }

        .actions {
            display: flex;
            gap: 0.4rem;
        }

        .pagination {
            margin-top: 1.1rem;
            text-align: center;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(5px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>

</head>

<body>

    <div class="main-card">

        <div class="header">
            <h1>📁 Categorias</h1>

            <a class="button button-primary" href="{{ route('categories.create') }}">
                ➕ Nova Categoria
            </a>
        </div>

        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Criada em</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>{{ $category->created_at?->format('d/m/Y H:i') }}</td>

                        <td class="actions">
                            <a class="button button-edit" href="{{ route('categories.edit', $category) }}">
                                ✏️ Editar
                            </a>

                            <form action="{{ route('categories.destroy', $category) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Excluir esta categoria?');">

                                @csrf
                                @method('DELETE')

                                <button class="button button-delete" type="submit">
                                    🗑️ Excluir
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 1.2rem;">
                            Nenhuma categoria cadastrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

    </div>

</body>
</html>
