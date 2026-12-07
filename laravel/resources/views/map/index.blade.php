<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>CAR Vision — Protótipo</title>
<link href="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.css" rel="stylesheet">
<style>
  *{box-sizing:border-box} body{margin:0;font-family:system-ui,sans-serif;display:flex;height:100vh}
  aside{width:320px;padding:16px;background:#0f2a1d;color:#e8f5e9;overflow:auto}
  h1{font-size:20px;margin:0 0 4px} small{opacity:.7}
  select,button{width:100%;padding:10px;margin:8px 0;border-radius:6px;border:0;font-size:15px}
  button{background:#43a047;color:#fff;cursor:pointer} button:disabled{opacity:.5}
  #status{margin:8px 0;padding:8px;background:#163d2a;border-radius:6px;font-size:14px}
  .row{display:flex;align-items:center;gap:8px;margin:4px 0;font-size:14px}
  .sw{width:14px;height:14px;border-radius:3px;flex:none}
  #map{flex:1}
</style>
</head>
<body>
<aside>
  <h1>CAR Vision</h1><small>Protótipo — classificação do uso e cobertura do solo</small>
  <label>Região</label><select id="region"></select>
  <button id="run">Processar região</button>
  <div id="status">Aguardando</div>
  <h3>Área por classe (ha)</h3><div id="stats"></div>
  <p><small>Clique em um polígono para revisar e corrigir a classe (validação humana).</small></p>
</aside>
<div id="map"></div>
<script src="https://unpkg.com/maplibre-gl@4.7.1/dist/maplibre-gl.js"></script>
<script>
const $ = s => document.querySelector(s);
const api = (p, o={}) => fetch('/api/v1/'+p, {headers:{'Content-Type':'application/json','Accept':'application/json'}, ...o}).then(r => r.status===204 ? null : r.json());
const map = new maplibregl.Map({container:'map', center:[-39.02,-4.98], zoom:10, style:{version:8,
  sources:{osm:{type:'raster',tiles:['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],tileSize:256,attribution:'© OpenStreetMap'}},
  layers:[{id:'osm',type:'raster',source:'osm'}]}});
let regions=[], classes=[], runId=null;

map.on('load', async () => {
  regions = await api('regions'); classes = await api('classes');
  $('#region').innerHTML = regions.map(r => `<option value="${r.id}">${r.name}</option>`).join('');
  //map.addSource('region', {type:'geojson', data:{type:'FeatureCollection',features:regions.map(r=>({type:'Feature',geometry:r.geometry}))}});
map.addSource('region', {
    type: 'geojson',
    data: {
        type: 'FeatureCollection',
        features: regions.map(r => ({
            type: 'Feature',
            properties: {
                id: r.id,
                name: r.name
            },
            geometry: typeof r.geometry === 'string'
                ? JSON.parse(r.geometry)
                : r.geometry
        }))
    }
});



  map.addLayer({id:'region-line',type:'line',source:'region',paint:{'line-color':'#fff','line-width':3}});
  map.addSource('cls', {type:'geojson', data:{type:'FeatureCollection',features:[]}});
  map.addLayer({id:'cls-fill',type:'fill',source:'cls',paint:{'fill-color':['get','color'],'fill-opacity':0.6}});
  map.addLayer({id:'cls-line',type:'line',source:'cls',paint:{'line-color':'#fff','line-width':0.5}});
  map.on('click','cls-fill', e => {
    const p = e.features[0].properties;
    const opts = classes.map(c => `<option value="${c.code}" ${c.code===p.class?'selected':''}>${c.name}</option>`).join('');
    new maplibregl.Popup().setLngLat(e.lngLat).setHTML(
      `<b>${p.name}</b><br>Confiança: ${(p.confidence*100).toFixed(0)}% · ${p.area_ha} ha${p.validated==='true'||p.validated===true?' ✔':''}<br>
       <select id="newcls">${opts}</select><button id="save">Salvar correção</button>`).addTo(map);
    setTimeout(() => $('#save').onclick = async () => {
      await api(`classifications/${p.id}/validate`, {method:'POST', body:JSON.stringify({class:$('#newcls').value})});
      await load(); document.querySelector('.maplibregl-popup')?.remove();
    });
  });
});

async function load() {
  map.getSource('cls').setData(await api(`runs/${runId}/geojson`));
  const s = await api(`runs/${runId}/stats`);
  $('#stats').innerHTML = s.map(x => `<div class="row"><span class="sw" style="background:${x.color}"></span>${x.name}: <b>${x.area_ha}</b></div>`).join('');
}

$('#run').onclick = async () => {
  $('#run').disabled = true; $('#status').textContent = 'pending';
  const run = await api('runs', {method:'POST', body:JSON.stringify({region_id:$('#region').value})});
  runId = run.id;
  const t = setInterval(async () => {
    const r = await api('runs/'+runId); $('#status').textContent = r.status;
    if (r.status === 'completed') { clearInterval(t); $('#run').disabled = false; await load(); }
    if (r.status === 'failed') { clearInterval(t); $('#run').disabled = false; $('#status').textContent = 'failed: ' + r.error; }
  }, 1500);
};
</script>
</body>
</html>
