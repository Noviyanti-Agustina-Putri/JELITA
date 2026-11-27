# Respiratory Run — Asset Credits

## 3D environment

- **Assets:** CommonTree_1, CommonTree_3, Bush_Common, Fern_1, Rock_Medium_1, Grass_Common_Short from *Stylized Nature MegaKit (Standard)*.
- **Creator:** Quaternius.
- **Source:** https://quaternius.com/packs/stylizednaturemegakit.html
- **License:** CC0 1.0 Universal. The supplied Standard archive identifies itself as a free subset (68 of 116 models) and includes `QUATERNIUS-LICENSE.txt`.
- **Changes:** Selected six glTF models; resized used 2048 px PNG textures to a maximum of 1024 px; kept texture alpha; updated relative texture paths; normalized model scale in the game; repeated environment meshes use `InstancedMesh`.

## Chasing animal

- **Asset:** Monitor Lizard (`monitor-lizard.glb`).
- **Creator:** vinish.dev.
- **Source:** https://vinish.dev/free-3d-models/lizards-and-reptiles
- **License:** Creative Commons Attribution 4.0 International (CC BY 4.0).
- **Credit line:** “Monitor Lizard” by vinish.dev (https://vinish.dev/free-3d-models/), CC BY 4.0.
- **Changes:** GLB is kept locally and scaled to the game scene. A small procedural bob and body sway animate the chase because the supplied model has no run animation.

## Player character — girl

- **Asset:** `girl.glb`, extracted from `3dexport_little_girl_1787922183.zip` supplied for this project.
- **Creator:** The archive does not identify a creator; the GLB node names include `Lindsey_Rig_V002_Noncommercial`.
- **Source:** User-supplied ZIP archive; no source URL or license text was included.
- **License:** Not verified. The embedded `Noncommercial` model identifier suggests a noncommercial restriction; confirm the original license before public or commercial distribution.
- **Changes:** Kept the supplied GLB locally, normalized its height, and enabled root-level run, jump, slide, lane-change, and stumble movement. The model has no skin/armature or animation clips, so limb animation is unavailable.

## Player character — boy (not integrated)

- **Asset:** `Stylized_3D_Boy_with_Cute_Features_450e765a-514d-4a4d-87c1-0718cb888fcb.blend` in `3dexport_stylized_3d_boy_with_cute_features_1789786106.zip`.
- **Creator / license:** The supplied license text entry is encrypted and cannot be read from the archive.
- **Source:** User-supplied ZIP archive; no source URL was included.
- **Status:** Blender is not installed in this environment, and the archive contains no GLB/FBX export. No substitute model was created. Provide a GLB export and its license details to enable this selection.

## Character animation audit

- The girl's supplied GLB contains 20 mesh nodes and no skins or animation clips. The monitor-lizard GLB contains one mesh node and no skins or animation clips. The current game can move/bob these models at the root, but does not animate their limbs or tail.

## Runtime

- **Asset:** Three.js 0.180.0 (`three.module.js` and `three.core.js`), `GLTFLoader.js`, and `BufferGeometryUtils.js`.
- **Creator:** Three.js contributors.
- **Source:** https://github.com/mrdoob/three.js/tree/r180
- **License:** MIT. The upstream license is included as `THREE-LICENSE.txt` alongside the local runtime files.
- **Changes:** GLTFLoader and BufferGeometryUtils imports point to the local Three.js module so the game does not request these files from a CDN.

No preview-only files or paid kit content were included. Other requested sources were not needed for this implementation.
