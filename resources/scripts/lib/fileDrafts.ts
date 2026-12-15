const newFileDraftKey = (uuid: string, directory: string) => `ibispanel:new-file:${uuid}:${directory}`;
const legacyFileDraftKey = (uuid: string, directory: string) => `pterodactyl:new-file:${uuid}:${directory}`;

export const readNewFileDraft = (uuid: string, directory: string): string => {
    try {
        const key = newFileDraftKey(uuid, directory);
        const current = sessionStorage.getItem(key);

        if (current !== null) {
            return current;
        }

        const legacy = legacyFileDraftKey(uuid, directory);
        const draft = sessionStorage.getItem(legacy);

        if (draft === null) {
            return '';
        }

        try {
            sessionStorage.setItem(key, draft);
            sessionStorage.removeItem(legacy);
        } catch {
            // Keep the legacy draft when storage cannot accept a copy.
        }

        return draft;
    } catch {
        return '';
    }
};

export const writeNewFileDraft = (uuid: string, directory: string, content: string): void => {
    try {
        if (content.length > 0) {
            sessionStorage.setItem(newFileDraftKey(uuid, directory), content);
        } else {
            sessionStorage.removeItem(newFileDraftKey(uuid, directory));
        }

        sessionStorage.removeItem(legacyFileDraftKey(uuid, directory));
    } catch {
        // Storage is full or blocked.
    }
};

export const clearNewFileDraft = (uuid: string, directory: string): void => writeNewFileDraft(uuid, directory, '');
