<x-filament-panels::page>
    <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px;">
        <aside style="background: rgba(0,0,0,0.3); border-radius: 12px; padding: 20px;">
            <div style="margin-bottom: 18px;">
                <label style="font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; opacity: 0.6;">Rango</label>
                <select wire:model.live="range" style="width:100%; margin-top:6px; padding: 8px; background: rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.1); border-radius: 6px; color: inherit;">
                    <option value="1">Hoy</option>
                    <option value="7">Últimos 7 días</option>
                    <option value="30">Últimos 30 días</option>
                </select>
            </div>

            <div style="font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; opacity: 0.6; margin-bottom: 10px;">
                URLs más clicadas
            </div>

            <div style="display:flex; flex-direction: column; gap: 6px; max-height: 70vh; overflow-y: auto;">
                @foreach($this->getUrls() as $row)
                    <button
                        type="button"
                        wire:click="$set('urlPath', @js($row['url']))"
                        style="text-align:left; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08);
                               background: {{ $urlPath === $row['url'] ? 'rgba(255,42,75,0.15)' : 'rgba(255,255,255,0.02)' }};
                               color: inherit; cursor: pointer;">
                        <div style="font-size: 0.85rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $row['label'] }}</div>
                        <div style="font-size: 0.7rem; opacity: 0.55; margin-top: 3px;">{{ $row['clicks'] }} clicks</div>
                    </button>
                @endforeach

                @if(empty($this->getUrls()))
                    <div style="opacity:0.5; font-size:0.85rem; padding: 10px 0;">Aún no hay clicks registrados. Navega por la web pública y vuelve.</div>
                @endif
            </div>
        </aside>

        <section style="background: rgba(0,0,0,0.3); border-radius: 12px; padding: 20px; min-height: 70vh;">
            @if($urlPath)
                @php($points = $this->getPoints())
                <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap:wrap; gap:10px;">
                    <div>
                        <div style="font-size: 0.7rem; letter-spacing: 3px; opacity:0.5;">URL</div>
                        <div style="font-size: 1rem; word-break: break-all;">{{ $urlPath }}</div>
                    </div>
                    <div style="display:flex; gap: 20px;">
                        <div>
                            <div style="font-size: 0.7rem; opacity: 0.5; letter-spacing:2px;">CLICKS</div>
                            <div style="font-size: 1.5rem; font-weight:600;">{{ count($points) }}</div>
                        </div>
                        <a href="{{ $urlPath }}" target="_blank" rel="noopener"
                           style="align-self:center; padding: 8px 16px; background: #ff2a4b; color: #fff; text-decoration: none; border-radius: 999px; font-size: 0.8rem; letter-spacing:2px; text-transform: uppercase;">
                            Abrir
                        </a>
                    </div>
                </div>

                <div id="heatmap-canvas"
                     style="position: relative; width: 100%; aspect-ratio: 16/10; background:
                        radial-gradient(circle at 25% 30%, rgba(255,42,75,0.08), transparent 40%),
                        radial-gradient(circle at 75% 60%, rgba(255,42,75,0.06), transparent 50%),
                        #0a0a0a;
                        border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.08);">
                    @foreach($points as $p)
                        <div style="position:absolute;
                                    left: {{ $p['x'] * 100 }}%;
                                    top: {{ $p['y'] * 100 }}%;
                                    width: 40px; height: 40px;
                                    margin-left: -20px; margin-top: -20px;
                                    border-radius: 50%;
                                    background: radial-gradient(circle, rgba(255,42,75,0.55), rgba(255,42,75,0) 70%);
                                    pointer-events: none;
                                    mix-blend-mode: screen;"></div>
                    @endforeach

                    @if(empty($points))
                        <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; opacity:0.4;">
                            Sin clicks en el rango seleccionado
                        </div>
                    @endif
                </div>

                <div style="margin-top: 12px; font-size: 0.75rem; opacity: 0.5;">
                    Cada punto es un click relativo al viewport del visitante. Mezcla por transparencia para ver zonas calientes.
                </div>
            @else
                <div style="display:flex; align-items:center; justify-content:center; height: 60vh; opacity: 0.5;">
                    Elige una URL de la lista
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
