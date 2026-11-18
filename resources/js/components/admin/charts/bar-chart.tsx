import { cn } from '@/lib/utils';

type BarItem = {
    label: string;
    value: number;
};

type BarChartProps = {
    data: BarItem[];
    className?: string;
    color?: string;
    emptyLabel?: string;
};

export default function BarChart({
    data,
    className,
    color = '#e31e24',
    emptyLabel = 'Sin datos para graficar',
}: BarChartProps) {
    const max = Math.max(...data.map((item) => item.value), 1);

    if (data.length === 0) {
        return (
            <p className="py-10 text-center text-sm text-muted-foreground">
                {emptyLabel}
            </p>
        );
    }

    return (
        <div className={cn('grid gap-3', className)}>
            {data.map((item) => {
                const width = `${Math.max((item.value / max) * 100, item.value > 0 ? 4 : 0)}%`;

                return (
                    <div key={item.label} className="grid gap-1.5">
                        <div className="flex items-center justify-between gap-3 text-sm">
                            <span className="truncate text-muted-foreground">
                                {item.label}
                            </span>
                            <span className="font-medium tabular-nums">
                                {item.value}
                            </span>
                        </div>
                        <div className="h-2.5 overflow-hidden rounded-full bg-muted">
                            <div
                                className="h-full rounded-full transition-all duration-500"
                                style={{ width, backgroundColor: color }}
                            />
                        </div>
                    </div>
                );
            })}
        </div>
    );
}
