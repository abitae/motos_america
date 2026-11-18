import { Input } from '@/components/ui/input';
import { cn } from '@/lib/utils';

const PRESET_COLORS = [
    { name: 'Negro', hex: '#111111' },
    { name: 'Blanco', hex: '#f5f5f5' },
    { name: 'Rojo', hex: '#c62828' },
    { name: 'Azul', hex: '#1565c0' },
    { name: 'Verde', hex: '#2e7d32' },
    { name: 'Amarillo', hex: '#f9a825' },
    { name: 'Naranja', hex: '#ef6c00' },
    { name: 'Gris', hex: '#757575' },
    { name: 'Plateado', hex: '#b0bec5' },
    { name: 'Dorado', hex: '#c9a227' },
] as const;

type ColorSwatchFieldProps = {
    name: string;
    hex: string | null;
    onNameChange: (name: string) => void;
    onHexChange: (hex: string) => void;
    className?: string;
};

function normalizeHex(value: string | null | undefined): string {
    if (!value) {
        return '#000000';
    }

    const trimmed = value.trim();

    if (/^#[0-9a-fA-F]{6}$/.test(trimmed)) {
        return trimmed.toLowerCase();
    }

    if (/^[0-9a-fA-F]{6}$/.test(trimmed)) {
        return `#${trimmed.toLowerCase()}`;
    }

    return '#000000';
}

export default function ColorSwatchField({
    name,
    hex,
    onNameChange,
    onHexChange,
    className,
}: ColorSwatchFieldProps) {
    const pickerValue = normalizeHex(hex);
    const selectedHex = hex ? normalizeHex(hex) : null;

    return (
        <div className={cn('grid gap-2', className)}>
            <div className="grid gap-2 sm:grid-cols-[1fr_auto_140px]">
                <Input
                    value={name}
                    placeholder="Nombre del color"
                    onChange={(event) => onNameChange(event.target.value)}
                />

                <label className="relative inline-flex size-9 shrink-0 cursor-pointer overflow-hidden rounded-md border border-input shadow-xs">
                    <span className="sr-only">Seleccionar color</span>
                    <span
                        className="absolute inset-0"
                        style={{ backgroundColor: pickerValue }}
                        aria-hidden
                    />
                    <input
                        type="color"
                        value={pickerValue}
                        onChange={(event) => {
                            const nextHex = event.target.value.toLowerCase();
                            onHexChange(nextHex);

                            if (!name.trim()) {
                                const preset = PRESET_COLORS.find(
                                    (color) => color.hex === nextHex,
                                );
                                if (preset) {
                                    onNameChange(preset.name);
                                }
                            }
                        }}
                        className="absolute inset-0 cursor-pointer opacity-0"
                    />
                </label>

                <Input
                    value={hex ?? ''}
                    placeholder="#000000"
                    onChange={(event) => onHexChange(event.target.value)}
                />
            </div>

            <div className="flex flex-wrap gap-2">
                {PRESET_COLORS.map((preset) => {
                    const isSelected = selectedHex === preset.hex;

                    return (
                        <button
                            key={preset.hex}
                            type="button"
                            title={preset.name}
                            aria-label={`Usar color ${preset.name}`}
                            aria-pressed={isSelected}
                            onClick={() => {
                                onHexChange(preset.hex);
                                if (!name.trim()) {
                                    onNameChange(preset.name);
                                }
                            }}
                            className={cn(
                                'size-7 rounded-full border border-black/10 transition',
                                isSelected
                                    ? 'ring-2 ring-ring ring-offset-2'
                                    : 'hover:scale-105',
                            )}
                            style={{ backgroundColor: preset.hex }}
                        />
                    );
                })}
            </div>
        </div>
    );
}
