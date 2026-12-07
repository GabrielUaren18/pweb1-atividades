# Estacionamento Campus — Revisão Laravel

**Aluno:** Gabriel Uaren

**Tema:** Tema 08 — Gestão de Estacionamento

Continuação do projeto [`sabado-letivo`](../sabado-letivo/), evoluindo as rotas do
estacionamento para grupos e resources. As classes `Veiculo`, `Carro`, `Moto` e
`Caminhonete` mantêm o cálculo polimórfico da tarifa por hora.

## Executar

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

As evidências dos comandos e das páginas verificadas estão em [`respostas.md`](respostas.md).
O mapa de rotas final será registrado aqui ao concluir as dez tarefas.
