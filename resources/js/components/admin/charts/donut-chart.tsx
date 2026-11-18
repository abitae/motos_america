import { cn } from '@/lib/utils';

type DonutSlice = {
    label: string;
    value: number;
    color: string;
};

type DonutChartProps = {
    data: DonutSlice[];
    className?: string;
    size?: number;
};

export default function DonutChart({
    data,
    className,
    size = 220,
}: DonutChartProps) {
    const total = data.reduce((sum, item) => sum + item.value, 0);
    const radius = 70;
    const circumference = 2 * Math.PI * radius;
    let offset = 0;

    return (
        <div className={cn('flex flex-col items-center gap-4 sm:flex-row', className)}>
            <svg
                width={size}
                height={size}
                viewBox="0 0 200 200"
                className="shrink-0"
                role="img"
                aria-label="Gráfico de dona"
            >
                <circle
                    cx="100"
                    cy="100"
                    r={radius}
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="22"
                    className="text-muted/40"
                />
                {total === 0 ? null : (
                    <g transform="rotate(-90 100 100)">
                        {data.map((slice) => {
                            if (slice.value <= 0) {
                                return null;
                            }

                            const length = (slice.value / total) * circumference;
                            const circle = (
                                <circle
                                    key={slice.label}
                                    cx="100"
                                    cy="100"
                                    r={radius}
                                    fill="none"
                                    stroke={slice.color}
                                    strokeWidth="22"
                                    strokeDasharray={`${length} ${circumference - length}`}
                                    strokeDashoffset={-offset}
                                    strokeLinecap="butt"
                                />
                            );
                            offset += length;

                            return circle;
                        })}
                    </g>
                )}
                <text
                    x="100"
                    y="96"
                    textAnchor="middle"
                    className="fill-foreground text-3xl font-semibold"
                >
                    {total}
                </text>
                <text
                    x="100"
                    y="118"
                    textAnchor="middle"
                    className="fill-muted-foreground text-[11px] uppercase tracking-wide"
                >
                    Total
                </text>
            </svg>

            <ul className="grid w-full gap-2 text-sm">
                {data.map((slice) => (
                    <li
                        key={slice.label}
                        className="flex items-center justify-between gap-3"
                    >
                        <span className="inline-flex items-center gap-2">
                            <span
                                className="size-2.5 rounded-full"
                                style={{ backgroundColor: slice.color }}
                            />
                            {slice.label}
                        </span>
                        <span className="font-medium tabular-nums">
                            {slice.value}
                            {total > 0 ? (
                                <span className="ml-2 text-muted-foreground">
                                    {Math.round((slice.value / total) * 100)}%
                                </span>
                            ) : null}
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}
