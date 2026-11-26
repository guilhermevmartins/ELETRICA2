# Revisão da Bancada Ladder

Revisão de 26/11/2026: exaustor estrela-triângulo, esteira com sensor de fim, abastecimento de tanque, separação de peças por altura e misturador analógico.

## Problemas corrigidos

- **Recuperação de projetos:** dados inválidos no armazenamento do navegador podiam interromper a abertura da bancada. Os programas agora são validados por exercício, mantendo os válidos e avisando quais não foram recuperados. Antes de gravar o estado recuperado, o conteúdo original é copiado para uma chave de recuperação quando o armazenamento permite.
- **Copiar e colar entre exercícios:** endereços ausentes no exercício de destino podiam ser inseridos. A colagem agora valida a seleção antes de modificar o programa.
- **Cálculos sequenciais:** o botão de teste rejeitava qualquer escrita repetida na mesma MW. Agora MOV e operações matemáticas podem atualizar a mesma memória em sequência, preservando a verificação de bobinas digitais duplicadas.
- **Sensores no passo a passo:** ao cruzar os limites do tanque ou da esteira, os indicadores digitais podiam continuar mostrando a situação anterior. A leitura física agora é atualizada após cada passo, mantendo a amostragem da lógica no início da próxima varredura.
- **Pausa da aba:** ao retornar de uma aba oculta, o relógio podia consumir até 250 ms de tempo acumulado. A simulação pausa enquanto o documento está oculto e limpa o tempo acumulado na mudança de visibilidade.
- **Atalhos do editor:** Ctrl+C, Ctrl+V e Ctrl+Z interceptavam eventos fora do editor. Agora só atuam na área Ladder e em suas ferramentas.
- **Comparadores durante arraste:** o indicador de arraste mostrava endereço indefinido e identificação de contato NF. Agora exibe o comparador e seus operandos.
- **Modelo do misturador:** o painel elétrico foi recuado para eliminar a sobreposição geométrica com o reservatório B.

## Verificação executada

Foram executadas 67 verificações de comportamento em JavaScript isolado: 19 da integração anterior e 48 desta revisão. As verificações passaram. A sintaxe dos scripts também passou, e a geometria dos cinco modelos gerou triângulos completos e coordenadas finitas em 16 estados.

Cobertura: ciclos de referência dos cinco exercícios, temporizadores, memórias SET/RESET, leituras analógicas, cálculos, divisão por zero, comparadores em paralelo, receitas, parada, recuperação e importação de projetos, versões antigas, colagem entre exercícios, exclusão, deslocamento de contatos, desfazer, bloqueio de edição em RUN, botoeiras com múltiplas origens, perda de foco, reinicialização e relógio da simulação. Na separadora, também foram verificados os sensores de altura, capacitivo e indutivo, a válvula 5/2, retorno dos cilindros simples, separação com guia já avançada e contagem única da calha final.

Os testes das operações do editor usam suas funções reais com adaptadores que substituem apenas a pintura e os elementos do DOM. Isso não verifica layout, eventos físicos do navegador, compilação dos shaders na GPU, tela cheia nem a aparência da renderização.

## Reprodução local

Na raiz do projeto, com Node instalado:

```powershell
node --test simuladores/bancada-misturador.test.cjs simuladores/bancada-auditoria.test.cjs
```

As suítes leem o código da bancada e incluem testes de sintaxe e geometria, além das verificações de comportamento. Os programas de referência pertencem apenas aos testes e não são carregados no editor do aluno.

O terminal da sessão não iniciou processos por uma falha do backend de sandbox do Windows. Por isso, a execução pelo Node local e a conferência visual interativa ficaram pendentes. Os resultados acima são dos trechos de código aplicados, executados no ambiente JavaScript isolado, e não de uma sessão de navegador.
