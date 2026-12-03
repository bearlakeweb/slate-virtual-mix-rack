<h1 align="center">Slate Virtual Mix Rack - Modular Mixing Plugin for Windows 10/11</h1>

<p align="center"><i>Slate Virtual Mix Rack is a channel strip plugin that lets you build a custom mixing chain from swappable console emulations, EQ modules, and compressors. It is used by home studio owners, mixing engineers, and producers who want the sound of classic analog gear inside their DAW.</i></p>

<p align="center"><img src="https://img.shields.io/badge/Status-Stable-44cc11?style=flat&labelColor=24292e" alt="Status Stable">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Windows-10%20%7C%2011-1668b0?style=flat&logo=windows&logoColor=white&labelColor=24292e" alt="Windows 10 | 11">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Type-Reference-8957e5?style=flat&labelColor=24292e" alt="Type Reference">&nbsp;&nbsp;<img src="https://img.shields.io/badge/License-MIT-0a65c2?style=flat&labelColor=24292e" alt="License MIT">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Release-2026-7e57c2?style=flat&labelColor=24292e" alt="Release 2026"></p>

<p align="center"><img src="./assets/cover.png" alt="Slate Virtual Mix Rack on Windows, reference page banner" width="100%"></p>

<p align="center">
  <a href="https://bearlakeweb.github.io/slate-virtual-mix-rack/">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="./assets/Click-dark.svg">
      <img src="./assets/Click-light.svg" alt="Open reference page" width="300">
    </picture>
  </a>
</p>

## About Slate Virtual Mix Rack

Slate Virtual Mix Rack is a modular channel strip plugin made by Slate Digital. Unlike a fixed channel strip that locks you into one console sound, it lets you load individual modules into a rack and rearrange them in any order. That flexibility is what separates it from all-in-one strip plugins that ship with a single signal path.

The plugin was built for people who mix music inside a DAW on Windows and want analog-flavored EQ, compression, and saturation without a rack of outboard gear. It runs as a VST, VST3, or AAX plugin inside your host, handles mono and stereo tracks, and sits alongside your other plugins in the insert chain. Sessions can be saved as presets and recalled later, so a chain you dial in on one song can be reused on the next.

## Requirements

| Spec | Minimum | Recommended |
|------|---------|-------------|
| OS | Windows 10 (64-bit) | Windows 11 (64-bit) |
| CPU | Intel Core i5 or AMD equivalent | Intel Core i7 or AMD Ryzen 7 |
| RAM | 8 GB | 16 GB or more |
| GPU | Any DirectX 11 capable display adapter | Dedicated GPU with 2 GB VRAM |
| Storage | 2 GB free space | 10 GB free space on an SSD |
| Host | VST3, VST2, or AAX compatible DAW | 64-bit DAW with VST3 support |

## What It Does

* Loads swappable modules into a single rack so you can arrange EQ, compression, and saturation in any order.
* Emulates classic console preamps and summing buses to add analog color to digital tracks.
* Provides analog-modeled EQ modules with shelf, bell, and high-pass controls for shaping tone.
* Applies compressor modules with attack, release, ratio, and makeup gain modeled on hardware units.
* Saves entire module chains as presets that can be recalled across sessions and projects.
* Runs virtual summing on mix buses to glue tracks together with console-style saturation.
* Reports gain reduction and level metering per module so you can see what each stage is doing.

## Why It's Useful

If you have ever mixed a song entirely with stock plugins, you know the feeling of a mix that sounds clean but flat. Slate Virtual Mix Rack gives you the color of a real console without buying one. You can put a preamp module first for warmth, an EQ next, then a compressor, and hear the track sit differently in the mix.

The modular design matters when you are working on several songs at once. Instead of rebuilding a chain from scratch for each track, you save the chain as a preset and load it on the next song. That keeps a record sounding consistent from the first track to the last, which is hard to do when every session starts from an empty insert slot.

It also removes the guesswork of stacking separate plugins. Everything lives in one window, modules are visual, and you can drag them into a different order to compare. That makes it faster to audition a compressor before or after an EQ, a decision that is tedious when each plugin has its own floating window.

## Getting Started

1. Download the installer from the Slate Digital website and run it, choosing the VST3 and AAX formats your DAW supports.
2. Open your DAW and rescan plugins, then insert Slate Virtual Mix Rack on a mono or stereo audio track.
3. Click the empty slot at the top of the rack and pick a module from the browser, starting with a preamp or EQ.
4. Add a second module below it, then drag the module headers to change their order and hear the difference.
5. Click Save Preset, name the chain, and confirm it appears in the preset list the next time you open the plugin.

## Common Tasks

**Build a vocal chain.** Insert the rack on a vocal track and load a preamp module first, then an EQ, then a compressor. Set the EQ high-pass around 80 Hz and dial the compressor until gain reduction peaks around 4 dB.

**Glue a drum bus.** Open the rack on your drum bus and load a console emulation followed by a bus compressor. Raise the input gain until the meters show gentle saturation, then set the compressor ratio to 2:1.

**Recall a mix chain on a new song.** Open the preset browser at the top of the rack, select the chain you saved from a previous session, and click Load. Adjust the input gain to match the new track's level.

**Compare two module orders.** Drag the compressor above the EQ and listen, then drag it back below. Toggle the bypass button on the rack to A/B the whole chain against the dry signal.

## FAQ

### Can I use Slate Virtual Mix Rack in more than one DAW on the same machine?
Yes. The installer places the VST3 and AAX files in the standard system folders, so any compatible DAW on that Windows machine can scan and load the plugin. Your presets are stored in a shared user folder and appear in every host.

### Does the rack support mono and stereo tracks?
It does. When you insert it on a mono track the modules run in mono, and on a stereo track they run in stereo with linked controls. Some console and summing modules are designed for stereo bus use only.

### How many modules can I load in a single rack?
The rack holds a fixed number of slots, and you can fill them in any combination of EQ, compression, preamp, and summing modules. Unused slots stay empty and add no processing load.

### Can I move a preset chain to another computer?
Yes. Copy the preset files from the Slate Digital presets folder in your user documents to the same folder on the other machine. The chain will appear in the preset browser after you restart your DAW.

## Notes

Slate Virtual Mix Rack is a product of Slate Digital. Windows, VST, VST3, and AAX are trademarks of their respective owners. Module availability and preset behavior may differ between plugin versions.