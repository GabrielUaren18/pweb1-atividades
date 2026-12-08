<?php

namespace App\Http\Controllers;

use App\Domain\Estacionamento\Caminhonete;
use App\Domain\Estacionamento\Carro;
use App\Domain\Estacionamento\Moto;
use App\Domain\Estacionamento\Veiculo;
use Illuminate\Http\Request;
use InvalidArgumentException;

class VeiculoController extends Controller
{
    private function criar(array $dados): Veiculo
    {
        // Monta o objeto concreto correspondente ao tipo escolhido no formulário.
        return match ($dados['tipo']) {
            'carro' => new Carro($dados['placa'], $dados['modelo']),
            'moto' => new Moto($dados['placa'], $dados['modelo']),
            'caminhonete' => new Caminhonete($dados['placa'], $dados['modelo']),
            default => throw new InvalidArgumentException('Tipo de veículo inválido.'),
        };
    }

    private function itens(): array
    {
        // Os exemplos são fixos; os novos veículos são reconstruídos dos dados da sessão.
        $fixos = [
            new Carro('ABC1D23', 'Sedan'),
            new Moto('XYZ2E34', 'CG 160'),
            new Caminhonete('BRA3F45', 'Hilux'),
        ];

        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('veiculos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        // A listagem inclui os exemplos fixos e os cadastros da sessão atual.
        return view('veiculos.index', ['veiculos' => $this->itens()]);
    }

    public function show(int $indice)
    {
        $veiculos = $this->itens();
        // Um índice que não existe não deve abrir uma página de detalhe inválida.
        if (! array_key_exists($indice, $veiculos)) {
            abort(404);
        }

        return view('veiculos.show', ['veiculo' => $veiculos[$indice], 'indice' => $indice]);
    }

    public function simular(Request $request, int $indice, float $quantidade = 1)
    {
        $veiculo = $this->itens()[$indice] ?? abort(404);
        $total = $veiculo->calcularTarifa($quantidade);

        if ($request->query('formato') === 'json') {
            // A query string permite reutilizar o cálculo como resposta de API.
            return response()->json([
                'veiculo' => $veiculo->getPlaca(),
                'quantidade' => $quantidade,
                'total' => $total,
            ]);
        }

        return view('veiculos.simular', compact('veiculo', 'indice', 'quantidade', 'total'));
    }

    public function json()
    {
        // paraArray() expõe apenas os dados necessários, evitando atributos private no JSON.
        $dados = array_map(
            fn (Veiculo $veiculo) => $veiculo->paraArray(),
            $this->itens()
        );

        return response()->json($dados);
    }

    public function create()
    {
        // Exibe o formulário; store() recebe e valida o envio.
        return view('veiculos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:carro,moto,caminhonete',
            'placa' => 'required|min:7',
            'modelo' => 'required|min:2',
        ]);

        try {
            $veiculo = $this->criar($dados);
        } catch (InvalidArgumentException $e) {
            // Validação da regra de negócio: devolve o erro para o campo do formulário.
            return back()
                ->withErrors(['placa' => $e->getMessage()])
                ->withInput();
        }

        // A sessão mantém o cadastro disponível nas próximas requisições do visitante.
        session()->push('veiculos', $dados);

        return redirect()->route('veiculos.index')
            ->with('sucesso', "{$veiculo->getPlaca()} cadastrada!");
    }
}
