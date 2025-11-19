<!DOCTYPE html>
<html>
<head>
    <title>5G Topology</title>

    <!-- FOMANTIC UI -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fomantic-ui@2.9.2/dist/semantic.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fomantic-ui@2.9.2/dist/semantic.min.js"></script>

    <!-- CYTOSCAPE -->
    <script src="https://unpkg.com/cytoscape/dist/cytoscape.min.js"></script>

    <!-- LEAFLET MAP -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body { margin:0; }
        #cy { width:100%; height:86vh; background:#f2f4f7; }
        .sidebar-btn { position:absolute; margin:10px; z-index:50; }
        .ui.dropdown .menu > .item { color: black !important; }
        .cy-node-status { pointer-events: none; }
        .leaflet-container { z-index: 5555; }
    </style>
</head>

<body>

<button class="ui blue icon button sidebar-btn" id="sidebarToggle" title="Toggle filters">
    <i class="bars icon"></i>
</button>

<!-- SIDEBAR -->
<div class="ui left vertical sidebar menu" id="smoSidebar"
     style="background:#1E3A8A; color:white; width:300px; padding-top:18px;">

    <div class="item">
        <h3 class="ui header" style="color:white; margin:0;">Topology Filters</h3>
    </div>

    <!-- GROUP FILTER -->
    <div class="item" style="padding-top:12px;">
        <label class="ui inverted small header" style="margin-bottom:6px; display:block;">Filter by Group</label>
        <div class="ui fluid multiple selection dropdown" id="groupDropdown">
            <input type="hidden" name="groups">
            <i class="dropdown icon"></i>
            <div class="default text">Select Groups</div>
            <div class="menu">
                <div class="item" data-value="CORE">CORE</div>
                <div class="item" data-value="CU">CU</div>
                <div class="item" data-value="DU">DU</div>
                <div class="item" data-value="RU">RU</div>
                <div class="item" data-value="UE">UE</div>
                <div class="item" data-value="SERVER_BOX">Servers</div>
            </div>
        </div>
    </div>

    <!-- VNF FILTER -->
    <div class="item" style="padding-top:12px;">
        <label class="ui inverted small header" style="margin-bottom:6px; display:block;">Filter by VNF Type</label>
        <div class="ui fluid multiple selection dropdown" id="vnfDropdown">
            <input type="hidden" name="vnfs">
            <i class="dropdown icon"></i>
            <div class="default text">Select VNFs</div>
            <div class="menu">
                <div class="item" data-value="AMF">AMF</div>
                <div class="item" data-value="SMF">SMF</div>
                <div class="item" data-value="UPF">UPF</div>
                <div class="item" data-value="UDM">UDM</div>
                <div class="item" data-value="AUSF">AUSF</div>
                <div class="item" data-value="PCF">PCF</div>
                <div class="item" data-value="NRF">NRF</div>
                <div class="item" data-value="CU-CP">CU-CP</div>
                <div class="item" data-value="CU-UP">CU-UP</div>
                <div class="item" data-value="DU">DU</div>
                <div class="item" data-value="RU">RU</div>
                <div class="item" data-value="UE">UE</div>
            </div>
        </div>
    </div>

    <!-- APPLY + CLEAR -->
    <div class="item" style="padding-top:18px;">
        <button class="ui green button" id="applyFilters" style="width:100%;">Apply Filters</button>
        <button class="ui red button" id="clearFilters" style="width:100%; margin-top:10px;">Clear All</button>
    </div>

    <div class="item" style="padding-top:8px; color:#d1d5db; font-size:12px;">
        Tip: select multiple groups or VNFs. Click a node to view details.
    </div>

</div>

<div class="pusher">
    <div id="cy"></div>
</div>

<!-- INFO MODAL -->
<div class="ui modal" id="infoModal">
    <i class="close icon"></i>
    <div class="header" id="modalHeader"></div>
    <div class="content" id="modalContent"></div>
    <div class="actions">
        <div class="ui approve blue button">Close</div>
    </div>
</div>


<script>
/* =======================
   INJECTED DATA
   ======================= */
const rawNodes = @json($nodes);
const rawEdges = @json($edges);


/* =======================
   CYTOSCAPE ELEMENTS
   ======================= */
const mainElements = rawNodes.map(n => ({
    data: {
        id: n.id,
        label: n.label,
        group: n.group,
        vnf_type: n.vnf_type,
        parent: n.parent ?? undefined,
        icon: n.icon ?? null,
        status: n.status ?? null,
        lat: n.lat ?? null,
        lon: n.lon ?? null,
        location_name: n.location_name ?? null,
    },
    position: { x: n.x, y: n.y }
}));

const statusElements = rawNodes
    .filter(n => n.group !== "SERVER_BOX")
    .map(n => ({
        data: {
            id: `${n.id}-status`,
            isStatusNode: true,
            parentNodeId: n.id,
            status: n.status ?? 'inactive'
        },
        position: { x: n.x - 28, y: n.y + 48 }
    }));

const edgeElements = rawEdges.map((e, i) => ({
    data: { id: "e" + i, source: e.source, target: e.target }
}));

const cy = cytoscape({
    container: document.getElementById('cy'),
    elements: [...mainElements, ...statusElements, ...edgeElements],

    style: [

        /* SERVER BOXES */
        {
            selector: 'node[group="SERVER_BOX"]',
            style: {
                'shape': 'round-rectangle',
                'width': 400,
                'height': 800,
                'background-color': '#E8EFF6',
                'border-color': '#0D47A1',
                'border-width': 4,
                'label': 'data(label)',
                'font-size': 20,
                'font-weight': 'bold',
                'color': '#0D47A1',
                'text-valign': 'top',
                'text-halign': 'center',
            }
        },

        /* ICON NODES */
        {
            selector: 'node[icon]',
            style: {
                'shape': 'rectangle',
                'background-image': 'data(icon)',
                'background-fit': 'contain',
                'background-opacity': 0,
                'background-color': 'transparent',
                'width': 70,
                'height': 70,
                'label': 'data(label)',
                'text-valign': 'bottom',
                'text-halign': 'center',
                'text-margin-y': 8,
                'font-size': 13,
                'color': '#0B2136',
            }
        },

        /* STATUS DOTS */
        {
            selector: 'node[isStatusNode]',
            style: {
                'shape': 'ellipse',
                'width': 12,
                'height': 12,
                'background-color': ele =>
                    ele.data('status') === 'active' ? '#2ECC71' : '#E74C3C',
                'border-width': 1,
                'border-color': '#ffffff',
            }
        },

        /* EDGES */
        {
            selector: 'edge',
            style: {
                'curve-style': 'taxi',
                'taxi-direction': 'rightward',
                'line-style': 'dashed',
                'line-color': '#00AA00',
                'width': 2,
            }
        }
    ],

    layout: { name: "preset" }
});


/* KEEP STATUS DOTS IN POSITION */
cy.nodes('[icon]').forEach(n => {
    const s = cy.getElementById(`${n.id()}-status`);
    if (!s.empty())
        s.position({ x: n.position().x - 28, y: n.position().y + 48 });
});


/* =======================
   SIDEBAR & FILTER LOGIC
   ======================= */
$('#sidebarToggle').on('click', () => $('#smoSidebar').sidebar('toggle'));

$('#groupDropdown').dropdown();
$('#vnfDropdown').dropdown();

$('#applyFilters').on('click', function () {
    const groups = ($('#groupDropdown').dropdown('get value') || "").split(',').filter(Boolean);
    const vnfs = ($('#vnfDropdown').dropdown('get value') || "").split(',').filter(Boolean);

    if (groups.length === 0 && vnfs.length === 0) {
        cy.nodes().show();
        cy.edges().show();
        return;
    }

    cy.nodes().hide();
    cy.edges().hide();

    let visible = cy.collection();

    groups.forEach(g => visible = visible.union(cy.nodes(`[group="${g}"]`)));
    vnfs.forEach(v => visible = visible.union(cy.nodes(`[vnf_type="${v}"]`)));

    visible.show();

    visible.forEach(n => {
        const parentId = n.data('parent');
        if (parentId)
            cy.getElementById(parentId).show();
    });

    visible.connectedEdges().show();
});

$('#clearFilters').on('click', function () {
    $('#groupDropdown').dropdown('clear');
    $('#vnfDropdown').dropdown('clear');
    cy.nodes().show();
    cy.edges().show();
});


/* =======================
   MODAL + MAP HANDLING
   ======================= */

let modalMap = null;

function initMap(lat, lon, title) {
    modalMap = L.map('modalMap').setView([lat, lon], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
    }).addTo(modalMap);

    L.marker([lat, lon]).addTo(modalMap)
        .bindPopup(title)
        .openPopup();
}

function destroyMap() {
    if (modalMap) {
        modalMap.remove();
        modalMap = null;
    }
}

/* ON NODE CLICK → OPEN MODAL */
cy.on("tap", "node[icon]", function (evt) {
    const d = evt.target.data();

    const connections = evt.target.connectedEdges()
        .map(e => `${e.data('source')} → ${e.data('target')}`)
        .join("<br>");

    const statusLabel = d.status === "active"
        ? `<span class="ui green label">Active</span>`
        : `<span class="ui red label">Inactive</span>`;

    let mapSection = "";
    if (d.lat && d.lon) {
        mapSection = `
            <h4 class="ui header">Geolocation</h4>
            <p><b>${d.location_name}</b></p>
            <p>Lat: ${d.lat}, Lon: ${d.lon}</p>
            <div id="modalMap" style="width:100%; height:250px; border-radius:8px; margin-top:10px;"></div>
        `;
    } else {
        mapSection = "<p>No location data.</p>";
    }

    $("#modalHeader").html(`${d.label} — ${d.vnf_type}`);
    $("#modalContent").html(`
        <h4 class="ui header">Overview</h4>
        <p><b>Group:</b> ${d.group}</p>
        <p><b>Status:</b> ${statusLabel}</p>
        <p><b>Parent:</b> ${d.parent ?? "None"}</p>

        <h4 class="ui header" style="margin-top:20px;">Connections</h4>
        <p>${connections || "None"}</p>

        ${mapSection}
    `);

    $("#infoModal")
        .modal({
            onVisible: () => {
                if (d.lat && d.lon) initMap(d.lat, d.lon, d.label);
            },
            onHidden: destroyMap
        })
        .modal("show");
});

</script>

</body>
</html>
