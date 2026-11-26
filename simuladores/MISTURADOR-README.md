# Misturador integrado à Bancada Ladder

Em `simuladores/bancada-ladder.php`, selecione **Misturador · dosagem analógica** no campo **Exercício**. O misturador compartilha o editor, os contatos em paralelo, as saídas em paralelo, a varredura do CLP, o renderizador 3D, os controles e os projetos dos demais exercícios. O endereço antigo `misturador-ladder.html` apenas redireciona para essa bancada.

O programa começa vazio. No painel lateral, escolha o grupo: **Redes e edição**, **Contatos**, **Comparadores**, **Movimentação**, **Matemáticos**, **Saídas e memória** ou **Temporizadores**. Os blocos aparecem conforme o grupo selecionado. Clique em um contato ou bloco para editar os operandos. O contato `TRUE` permite redes de cálculo incondicionais.

| Endereço | Função | Escala |
| --- | --- | --- |
| AI0 | Nível medido do tanque | 0–100 L → 0–10 V → 0–30000 |
| AI1 | Referência de quantidade A | 0–100 L → 0–10 V → 0–30000 |
| AI2 | Referência de quantidade B | 0–100 L → 0–10 V → 0–30000 |
| I0.0 / I0.1 | Partida / parada | Botoeiras momentâneas |
| I0.2 / I0.3 | Tanque vazio / nível máximo | Digital |
| I0.4 / I0.5 | Produto A / B disponível | Digital |
| I0.6 | Lote descarregado | Pulso de 500 ms |
| Q0.0 / Q0.1 | Entrada A / B | 5 L/s / 4 L/s |
| Q0.2 | Agitador | Digital |
| Q0.3 | Descarga | 8 L/s |
| Q0.4 | Sinalização de conclusão | Digital |
| MW0–MW15 | Memórias numéricas | Ponto flutuante |

MOV copia o valor bruto; o aluno faz as conversões com MUL, DIV, ADD e SUB. Os comparadores aceitam AI, MW ou constantes. Divisão por zero preserva o destino e informa o erro no monitor. A mesma biblioteca fica disponível nos demais exercícios. No tanque existente, AI0 acompanha o nível; os canais livres têm ajuste de tensão de 0 a 10 V.

O aluno deve dosar os produtos, misturar durante 5 s e descarregar. A avaliação admite ±0,5 L por produto e uma varredura de 50 ms de tolerância no tempo de mistura, considerando a atualização do TON e o acionamento físico. Alimentar após iniciar a descarga invalida o lote. As referências da receita não comandam as válvulas automaticamente.

Salvar projeto usa o formato da própria bancada, versão 6, incluindo o misturador e os operandos numéricos. Projetos anteriores nas versões 1 a 5 continuam importando. O formato da tela separada antiga não é importado pelo editor original. Reiniciar a planta preserva o programa e as referências do misturador, esvazia o tanque e repõe os estoques.

## Testes

```powershell
node --test simuladores/bancada-misturador.test.cjs simuladores/bancada-auditoria.test.cjs
```

A suíte lê o código da bancada e verifica sintaxe, 19 casos de lógica e geração da geometria 3D em quatro estados. Cobre as escalas, MOV e matemática, comparação em paralelo, bobinas digitais anteriores, TON, SET/RESET, aprovação de receitas, parada, arquivos antigos e operandos inválidos. Os programas usados nos testes não são carregados no editor do aluno.

Na integração, os 19 casos de lógica, a sintaxe dos scripts e a geração da geometria passaram em JavaScript isolado. A execução pelo Node local e a conferência visual do navegador ficaram pendentes porque o terminal da sessão não conseguiu iniciar processos.

Conferência visual: selecionar o misturador na bancada, girar a câmera, testar tela cheia e botoeiras, alternar grupos, editar MOV e comparadores, salvar/carregar e rolar um programa longo durante RUN.

A revisão dos cinco exercícios, as correções adicionais e os limites da verificação estão em `AUDITORIA-LADDER.md`.
