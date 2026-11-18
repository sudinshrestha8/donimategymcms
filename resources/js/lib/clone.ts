/**
 * Deep-copies plain JSON data. Unlike structuredClone, this also accepts Vue reactive proxies.
 */
export function cloneData<T>(value: T): T {
    return value === undefined ? value : JSON.parse(JSON.stringify(value));
}
