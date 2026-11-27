# Respiratory Quest asset notes

## Original assets in this prototype

- pixel/nasal-tileset.png: original 16×16 raster atlas with mucosa, paired airway floor, septum, concha edges, vestibular hairs, mucus, dust, nares and posterior opening tiles.
- pixel/explorer-sheet.png: original 16×24 four-direction explorer sheet with four walk/idle frames per direction.
- pixel/oxy-sheet.png: original 12×12 four-frame animated companion sheet.
- pixel/air-particles.png: original 8×16 particle sheet used for animated airflow.
- pixel/asset-map.json and scripts/generate-respiratory-pixel-art.mjs: source tile/sprite map and reproducible pixel-grid art generator.
- organs/nose/nasal-cavity.svg: original educational sagittal-style illustration. It shows the nasal cavity and septum, with a simplified route toward the pharynx. It is a game illustration, not a diagnostic reference.
- public/js/respiratory-quest/world.js builds the connected paired nasal passage tilemap and its collision grid; tile-renderer.js composites the actual PNG assets into the gameplay view and landing-page screenshot.

## Anatomy references

- NCBI Bookshelf / StatPearls, Anatomy, Head and Neck, Nasal Cavity: paired passages separated by the septum, anterior nares, posterior choanae opening toward the nasopharynx, and conchae projecting from the lateral walls.
- NCBI Bookshelf / StatPearls, Physiology, Nasal: mucus traps particles and cilia move mucus toward the pharynx.

The visual is simplified for a Grade V learning game and is not a clinical illustration.

## Reused JeLiTa GLB models

The project audit found 11 `.glb` files in `public/models` and no `.gltf` files. The organ-named assets are `hidung.glb`, `faring.glb`, `laring.glb`, `trakea.glb`, `bronkiolus.glb`, `alveolus.glb`, `diafragma.glb`, `paru_paru_kanan.glb`, and `paru_paru_kiri.glb`; `lung-anatomy-3d-model.glb` and `lungs_3d_model.glb` are also present. Inspection found one mesh and one material in each model, with no embedded animations. The generic mesh/material names mean separate internal organ parts are not available for independent selection.

Level 1 reuses `public/models/hidung.glb` without altering the original. It is 58,387,348 bytes (about 55.7 MiB), with one position accessor containing 1,015,396 vertices and one embedded JPEG of 2,458,136 bytes. It lists `KHR_materials_volume` and `FB_ngon_encoding` as used extensions; neither is required. The model is loaded only when the learner requests it, and only Level 1's model is requested. Loading progress is displayed. The local static-file HTTP check returned 200 with `Content-Type: model/gltf-binary`.

The Materials page already loads Google `<model-viewer>` 4.0 from its CDN with `camera-controls`, a neutral environment, exposure 1, soft shadow, and an automatic-radius 75-degree camera orbit. Respiratory Quest reuses that library and camera pattern. Rotation is handled by the viewer; zoom buttons adjust its camera orbit; reset restores the automatic target and radius. No per-part hotspots are shown because the nose GLB is a single mesh. No GLB optimization tool was installed during implementation, so the source model remains unchanged and the large download is still a performance limitation on slower connections or devices. Browser rendering and camera interaction still need an authenticated interactive session for final visual verification.

## Existing project assets

The project already contains a pixel-art forest pack documented in public/assets/pixel-art/ASSET-MAP.md, including its source and use terms. Respiratory Quest does not copy or modify those sprites in this prototype.

## Requested external packs

The itch.io pages were inspected on 2026-11-27. No pack was downloaded or extracted in this implementation. The following pages list free/name-your-price downloads and game-use terms:

- Pixel Platformer Tileset by reodesuxz: free download; personal and commercial use permitted; redistribution of source files prohibited.
- Free Pixel Platformer Tileset Vol. 2 by reodesuxz: free download; personal and commercial use permitted; redistribution of source files prohibited.
- Bubble by SlowDevelopment: free download; commercial and non-commercial game use permitted; redistribution prohibited.
- Pixel Crawler by Anokolisa: the page could not be opened using the available web tool. Price, license and downloadable archive were not verified.

No source archives are present in this asset directory. The listed packs remain optional manual downloads.
