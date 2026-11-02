/** Official IbisPanel wordmark; the source PNG is retained in public/brand. */
export default function IbisMark({ className }: { className?: string }) {
    return <img src='/brand/ibis-wordmark.png' alt='IbisPanel' className={`ibis-auth-mark ${className ?? ''}`} />;
}
