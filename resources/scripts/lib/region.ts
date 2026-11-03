const regionCodes = Array.from({ length: 26 * 26 }, (_, index) =>
    String.fromCharCode(65 + Math.floor(index / 26), 65 + (index % 26))
);
const displayNames = new Intl.DisplayNames(['en'], { type: 'region' });

export function countryFlag(code: string): string {
    return /^[A-Z]{2}$/.test(code)
        ? String.fromCodePoint(...[...code].map((character) => 127397 + character.charCodeAt(0)))
        : '';
}

export const countryOptions = [
    { value: '', label: 'No country' },
    ...regionCodes
        .map((code) => ({ code, name: displayNames.of(code) ?? code }))
        .filter(({ code, name }) => name !== code)
        .sort((a, b) => a.name.localeCompare(b.name))
        .map(({ code, name }) => ({ value: code, label: `${countryFlag(code)} ${name}` })),
];
