@extends('layouts.admin')

@section('title', 'Mais vendidos')

@section('content')
    <div class="page-head">
        <h1 class="page-title">Relatório de mais vendidos</h1>
    </div>
    <div class="panel">
        <table class="admin-grid">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Qtd vendida</th>
                    <th>Receita</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row->title }}</td>
                        <td>{{ $row->qty }}</td>
                        <td>{{ brl($row->revenue) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty">Nenhum registro encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
