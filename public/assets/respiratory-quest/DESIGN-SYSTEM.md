# Respiratory Quest global design system

This is the source of truth for the game's visual environment and camera assignment. The runtime level manifest is in public/js/respiratory-quest/design-system.js.

## Visual identity

- Cute anatomical pixel art: anatomy is recognizable first, with friendly color and character styling.
- Use the tissue, airway, oxygen, carbon dioxide, ink and highlight tokens from design-system.js.
- Environment art must depict the respiratory organ being explored and its connected airway.
- Do not use garden, forest, generic cave/dungeon, or unrelated decorative imagery.
- Keep the explorer and Oxy at consistent sprite scale and pixel outline.
- Build the world from 16px raster PNG tiles and animate 16-bit sprite sheets on a consistent pixel grid.
- Do not use a vector diagram as gameplay scenery or place raster sprites over a vector environment.
- Preserve sharp pixel edges with nearest-neighbor rendering.

## Camera contract

| Level | Anatomy | Camera | Movement |
| --- | --- | --- | --- |
| 1 | Paired nasal cavities and vestibule | Top-down | Four directions |
| 2 | Pharynx | Side scroll | Horizontal and jump |
| 3 | Larynx and vocal folds | Side scroll | Horizontal and jump |
| 4 | Trachea and cartilage rings | Side scroll | Horizontal and jump |
| 5 | Right and left bronchi | Top-down | Four directions |
| 6 | Bronchioles | Top-down | Four directions |
| 7 | Alveoli and capillaries | Top-down with gas exchange view | Four directions |

Camera mode changes only at a level transition. Paru-paru are the location containing the airway branches, not a separate link in the airway sequence.

## Anatomy continuity

The route is nose or mouth → pharynx → larynx → trachea → bronchi → bronchioles → alveoli. Every level entrance and exit must depict the adjacent structure so the airway reads as a continuous route. Level 5 branches to both lungs; Level 6 narrows progressively toward alveolar sacs; Level 7 depicts oxygen and carbon dioxide diffusion between alveoli and capillaries.

## Level 1 implementation

Before play, Level 1 has an optional-to-load 3D nose observation stage that reuses JeLiTa's `public/models/hidung.glb` through the same Google `<model-viewer>` 4.0 CDN and camera-controls approach used on the Materials page. The GLB is attached only after the learner requests it; download progress and load errors are shown. Rotation and scroll/pinch zoom use the viewer, with explicit zoom and camera-reset buttons. The model is one mesh with one material and has no animation, so the observation panel explains the whole nose and does not pretend to select internal parts.

The playable scene remains a separate axial top-down tilemap of paired nasal air spaces divided by a septum. It uses raster tissue and airway tiles, concha edge sprites, a vestibule with hair sprites, trapped dust, mucus, animated airflow, an animated explorer sheet, and Oxy's animated sheet. Both passages join a posterior channel toward the pharynx. Tile collision keeps the explorer inside the lumen and around concha projections. Existing localStorage progress fields remain intact; saved positions that no longer fit are moved to the new spawn without resetting objectives or XP. If the 3D viewer or GLB cannot load, a clear message allows the learner to continue the separate gameplay scene.

## Locked implementation boundary

Levels 2–7 are specified in the shared manifest but remain locked. Add playable content after the Level 1 prototype has been reviewed and tested, then keep each level's camera and anatomy aligned with this document.

## Anatomy reference

- NCBI Bookshelf / StatPearls, Anatomy, Head and Neck, Nasal Cavity: paired spaces divided by the septum; anterior nares connect to posterior choanae and the nasopharynx; conchae project from lateral walls and create channels.
- NCBI Bookshelf / StatPearls, Physiology, Nasal: mucosa and mucus condition air and trap particles; cilia move mucus and trapped material toward the pharynx.

The game artwork is a simplified educational scene, not a clinical illustration.
