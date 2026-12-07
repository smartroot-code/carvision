# Roteiro — Vídeo de apresentação do protótipo CAR Vision (3 min)

Gravação sugerida: OBS Studio / gravador de tela, 1080p, narração em português. Janelas abertas: navegador em
`http://localhost:8000`, `http://localhost:15672` (RabbitMQ) e terminal com `docker compose ps`.

| Tempo | Cena (tela) | Narração |
|---|---|---|
| 0:00–0:20 | Slide/arte: logo CAR Vision + título | "O CAR Vision é uma plataforma que automatiza o mapeamento do uso e da cobertura do solo com inteligência artificial e geoprocessamento. Vou mostrar o protótipo integrado." |
| 0:20–0:50 | Diagrama lógico (doc. §3.3) | "A arquitetura é um monólito modular Laravel, que cuida de projetos, auditoria e orquestração, com serviços Python para a IA. O PostGIS guarda os resultados espaciais, o MinIO guarda as imagens, e tudo roda em Docker Swarm." |
| 0:50–1:05 | Terminal: `docker compose ps` | "Aqui estão os serviços ativos: Laravel, filas, API Python, workers, PostGIS, Redis, RabbitMQ e MinIO." |
| 1:05–1:30 | Navegador: mapa, seleção da região piloto no Ceará | "O usuário seleciona a região piloto, no Ceará, e solicita o processamento." |
| 1:30–2:00 | Clique em **Processar região**; status muda; painel do RabbitMQ mostrando a fila `classification` | "O Laravel cria uma execução, envia a solicitação autenticada ao serviço Python, que publica a tarefa no RabbitMQ. Um worker processa e devolve o resultado. Cada execução tem estado, parâmetros e versão do modelo registrados." |
| 2:00–2:25 | Mapa colorido + painel de área por classe | "O resultado é importado para o PostGIS e exibido no mapa, com a área por classe em hectares. Neste protótipo, a classificação é simulada, para demonstrar o fluxo; os modelos U-Net e DeepLab entram na fase de IA." |
| 2:25–2:48 | Clique em polígono → trocar classe → salvar | "Na validação humana, o especialista seleciona um polígono, vê a classe e a confiança e registra a correção. A decisão fica auditada e poderá alimentar o treinamento dos modelos." |
| 2:48–3:00 | Slide com roadmap (4 fases) | "Os próximos passos são aquisição Sentinel-2, modelos reais, detecção de mudanças e integração com o CAR. O sistema aponta divergências para análise técnica, sem declarar irregularidades automaticamente. Obrigado." |

## Checklist de gravação
- [ ] `migrate --seed` executado e região visível no mapa
- [ ] Teste prévio: um processamento completo (≈10 s)
- [ ] Fechar abas/notificações; zoom do navegador 110%
- [ ] Exportar em MP4 (H.264) e revisar duração ≤ 3:00
