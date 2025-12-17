<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Convertisseur de documents en JSON</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
  <style>
    body { font-family: sans-serif; padding: 2rem; background: #f9f9f9; }
    input, button { margin: 1rem 0; padding: 0.5rem; background: #477495;}
  </style>
</head>
<body>
  <h1>Convertisseur PDF, XLSX, DOCX, CSV en JSON vers base de données</h1>
  <input type="file" id="fileInput" accept=".pdf,.xls,.xlsx,.doc,.docx,.csv" />
  <button onclick="convertFile()">Envoyer vers la base de données</button>

  <script>
    async function convertFile() {
      const fileInput = document.getElementById('fileInput');
      const file = fileInput.files[0];
      if (!file) return alert('Veuillez sélectionner un fichier.');

      // ...existing code...
const extension = file.name.split('.').pop().toLowerCase();
if (['xlsx', 'xls'].includes(extension)) {
    const data = await file.arrayBuffer();
    const workbook = XLSX.read(data, { type: 'array' });
    const json = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], { defval: null });
    sendToServer(json, file.name);
} else if (['docx', 'doc'].includes(extension)) {
    const reader = new FileReader();
    reader.onload = function(event) {
        mammoth.extractRawText({ arrayBuffer: event.target.result })
            .then(result => {
                const json = { text: result.value };
                sendToServer(json, file.name);
            });
    };
    reader.readAsArrayBuffer(file);
} else if (extension === 'pdf') {
    const reader = new FileReader();
    reader.onload = function () {
        const typedArray = new Uint8Array(reader.result);
        pdfjsLib.getDocument(typedArray).promise.then(async pdf => {
            let textContent = '';
            for (let i = 1; i <= pdf.numPages; i++) {
                const page = await pdf.getPage(i);
                const content = await page.getTextContent();
                textContent += content.items.map(item => item.str).join(' ') + '\n';
            }
            sendToServer({ text: textContent }, file.name);
        });
    };
    reader.readAsArrayBuffer(file);
} else if (extension === 'csv') {
    const reader = new FileReader();
    reader.onload = function(event) {
        const data = event.target.result;
        const workbook = XLSX.read(data, { type: 'string' });
        const json = XLSX.utils.sheet_to_json(workbook.Sheets[workbook.SheetNames[0]], { defval: null });
        sendToServer(json, file.name);
    };
    reader.readAsText(file);
} else {
    alert('Format non supporté.');
}
 
// ...existing code...
    }
    function sendToServer(data, filename) {
      fetch('/annuaire/php/admin/upload-json.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ filename: filename, content: data })
      })
      .then(response => {
        if (!response.ok) throw new Error("Erreur lors de l'envoi");
        return response.json();
      })
      .then(res => alert("Importation réussie : " + res.message))
      .catch(err => alert("Erreur : " + err.message));
    }
  </script>
</body>
</html>