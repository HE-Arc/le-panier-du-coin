// Aperçu des photos + choix de la couverture (formulaires « Publier » et « Modifier une annonce »).
// La couverture est toujours placée en 1re position :
// - création : le contrôleur marque la 1re photo reçue (photos[0]) comme is_primary ;
// - édition  : le champ caché "cover" indique la couverture (id existant ou "new-<n>").

document.addEventListener('DOMContentLoaded', () => {

    //Récupération via le DOM des différents éléments
    const input = document.getElementById('photos');
    const dropzone = document.getElementById('photos-dropzone');

    const preview = document.getElementById('photos-preview');
    const errorBox = document.getElementById('photos-error');
    const counter = document.getElementById('photos-count');

    // Seulement sur la page d'édition
    const coverInput = document.getElementById('photos-cover');
    const removedBox = document.getElementById('photos-removed');


    //Si rien : return
    if(!input || !preview)return;

    //Constantes
    const MAX_FILES = 4;
    const MAX_SIZE = 5 * 1024 * 1024;

    const TYPES = ['image/jpeg','image/png'];

    // Chaque élément est soit une photo existante { id, url }, soit une nouvelle { file }
    // items[0] = couverture
    let items = JSON.parse(preview.dataset.existing || '[]');
    let removedIds = [];   // id des photos existantes retirées
    let urls = [];


    //Affichage
    function el(tag,className,text){
        const node = document.createElement(tag);
        if(className)node.className = className;
        if(text)node.textContent = text;
        return node;
    }

    //Ajout des fichiers dans la list celon les contraintes
    function addFiles(list){
        const errors = [];
        for(const file of list){
            const alreadyHere = items.some(i => i.file && i.file.name === file.name && i.file.size === file.size && i.file.lastModified === file.lastModified);
            if(alreadyHere)continue;
            if(!TYPES.includes(file.type)){
                errors.push(`« ${file.name} » n'est pas un JPG ou un PNG.`);
                continue;
            }

            if(file.size > MAX_SIZE){
                errors.push(`${file.name} dépasse 5 Mo.`);
                continue;
            }

            // Les photos existantes comptent aussi dans la limite
            if(items.length >= MAX_FILES){
                errors.push(`4 photos au maximum : ${file.name} n'as pas été ajouté.`);
                continue;
            }

            items.push({ file });
        }
        errorBox.textContent = errors.join(' ');
        update();
    }

    //Défini l'image a utiliser en couverture index = 0 -> première image
    //permet également de redéfinir cela
    function setCover(index){
        items.unshift(items.splice(index,1)[0]);
        update();
    }

    //delete - si c'était une photo existante, on retient son id pour le serveur
    function removeFile(index){
        const [removed] = items.splice(index, 1);
        if (removed.id) removedIds.push(removed.id);
        update();
    }

    //Ajout sync : l'input ne contient que les nouveaux fichiers + remplissage des champs cachés
    function syncInput(){
        const newItems = items.filter(item => item.file);

        const dt = new DataTransfer();
        newItems.forEach(item => dt.items.add(item.file));
        input.files = dt.files;

        // Couverture = items[0] : son id si elle existe déjà, sinon "new-<position dans photos[]>"
        if (coverInput) {
            const cover = items[0];
            coverInput.value = !cover ? '' : (cover.id ?? `new-${newItems.indexOf(cover)}`);
        }

        // Un champ caché remove_photos[] par photo existante retirée
        if (removedBox) {
            removedBox.replaceChildren(...removedIds.map(id => {
                const hidden = el('input');
                hidden.type = 'hidden';
                hidden.name = 'remove_photos[]';
                hidden.value = id;
                return hidden;
            }));
        }
    }

    //update data
    function update(){
        syncInput();
        render();
    }

    //affichage
    function render() {
        urls.forEach(u => URL.revokeObjectURL(u));
        urls = [];
        preview.replaceChildren();
        counter.textContent = `${items.length} / ${MAX_FILES} photos`;

        items.forEach((item, index) => {
            const isCover = index === 0;
            // Une photo existante a déjà son URL, une nouvelle a besoin d'un aperçu
            const url = item.file ? URL.createObjectURL(item.file) : item.url;
            if (item.file) urls.push(url);
            const name = item.file ? item.file.name : `la photo ${index + 1}`;

            const figure = el('figure', 'relative overflow-hidden rounded-xl border ' +
                (isCover ? 'border-terracotta-400 ring-2 ring-terracotta-200' : 'border-ink/10'));

            // Cliquer sur l'image = la mettre en couverture
            const pick = el('button', 'block w-full');
            pick.type = 'button';
            pick.setAttribute('aria-pressed', String(isCover));
            pick.setAttribute('aria-label', isCover ? `${name} : photo de couverture` : `Mettre ${name} en couverture`);
            pick.addEventListener('click', () => setCover(index));

            const img = el('img', 'aspect-square w-full object-cover');
            img.src = url;
            img.alt = '';
            pick.append(img);

            // Bouton × pour retirer la photo
            const remove = el('button', 'absolute right-1.5 top-1.5 grid h-6 w-6 place-items-center rounded-full bg-ink/70 text-sm leading-none text-paper hover:bg-ink', '×');
            remove.type = 'button';
            remove.setAttribute('aria-label', `Retirer ${name}`);
            remove.addEventListener('click', () => removeFile(index));

            const caption = isCover
                ? el('figcaption', 'bg-terracotta-50 px-2 py-1.5 text-center text-[10px] font-semibold text-terracotta-700', 'Couverture')
                : el('figcaption', 'bg-cream px-2 py-1.5 text-center text-[10px] font-semibold text-ink/50', 'Mettre en couverture');

            figure.append(pick, remove, caption);
            preview.append(figure);
        });

        // Cases vides : cliquables pour ajouter une photo
        for (let i = items.length; i < MAX_FILES; i++) {
            const slot = el('label', 'grid aspect-square cursor-pointer place-items-center rounded-xl border border-dashed border-ink/20 bg-cream text-xl text-ink/35 transition hover:border-terracotta-300 hover:text-terracotta-500', '+');
            slot.htmlFor = 'photos';
            slot.setAttribute('aria-label', 'Ajouter une photo');
            preview.append(slot);
        }
    }

    // Sélection via le bouton « Choisir des photos »
    input.addEventListener('change', () => {
        addFiles([...input.files]); // copie AVANT que syncInput ne remplace input.files
    });

    // Glisser-déposer sur la zone
    const highlight = ['border-terracotta-400', 'bg-terracotta-50'];
    ['dragenter', 'dragover'].forEach(type => dropzone.addEventListener(type, e => {
        e.preventDefault();
        dropzone.classList.add(...highlight);
    }));
    ['dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, () => {
        dropzone.classList.remove(...highlight);
    }));
    dropzone.addEventListener('drop', e => {
        e.preventDefault();
        addFiles(e.dataTransfer.files);
    });

    // Premier affichage + remplissage initial du champ "cover"
    update();
});
