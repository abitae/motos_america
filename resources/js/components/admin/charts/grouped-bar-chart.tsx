import { cn } from '@/lib/utils';

type GroupedBarItem = {
    label: string;
    published: number;
    drafts: number;
};

type GroupedBarChartProps = {
    data: GroupedBarItem[];
    className?: string;
};

export default function GroupedBarChart({
    data,
    className,
}: GroupedBarChartProps) {
    const max = Math.max(
        ...data.flatMap((item) => [item.published, item.drafts]),
        1,
    );
    const chartHeight = 180;

    return (
        <div className={cn('grid gap-4', className)}>
            <div className="flex items-end justify-between gap-3 overflow-x-auto pb-1">
                {data.map((item) => {
                    const publishedHeight =
                        (item.published / max) * chartHeight;
                    const draftsHeight = (item.drafts / max) * chartHeight;

                    return (
                        <div
                            key={item.label}
                            className="flex min-w-16 flex-1 flex-col items-center gap-2"
                        >
                            <div
                                className="flex items-end justify-center gap-1"
                                style={{ height: chartHeight }}
                            >
                                <div
                                    className="w-4 rounded-t bg-[#16a34a] transition-all duration-500"
                                    style={{
                                        height: Math.max(publishedHeight, 2),
                                    }}
                                    title={`Publicados: ${item.published}`}
                                />
                                <div
                                    className="w-4 rounded-t bg-slate-400 transition-all duration-500"
                                    style={{
                                        height: Math.max(draftsHeight, 2),
                                    }}
                                    title={`Borradores: ${item.drafts}`}
                                />
                            </div>
                            <span className="text-xs text-muted-foreground">
                                {item.label}
                            </span>
                        </div>
                    );
                })}
            </div>

            <div className="flex flex-wrap gap-4 text-xs text-muted-foreground">
                <span className="inline-flex items-center gap-2">
                    <span className="size-2.5 rounded-sm bg-[#16a34a]" />
                    Publicados actualizados
                </span>
                <span className="inline-flex items-center gap-2">
                    <span className="size-2.5 rounded-sm bg-slate-400" />
                    Borradores actualizados
                </span>
            </div>
        </div>
    );
}
