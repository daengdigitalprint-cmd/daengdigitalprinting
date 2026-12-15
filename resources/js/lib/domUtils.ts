// DOM Utility Functions untuk menghindari error nextSibling dan DOM manipulation
export class DOMUtils {
    private static instance: DOMUtils;
    private retryAttempts = 0;
    private maxRetries = 3;

    private constructor() { }

    public static getInstance(): DOMUtils {
        if (!DOMUtils.instance) {
            DOMUtils.instance = new DOMUtils();
        }
        return DOMUtils.instance;
    }

    // Safe DOM query selector dengan retry mechanism
    public safeQuerySelector(selector: string, retryCount = 0): Element | null | Promise<Element | null> {
        try {
            const element = document.querySelector(selector);
            if (element) {
                return element;
            }

            // Jika element tidak ditemukan dan masih bisa retry
            if (retryCount < this.maxRetries) {
                return new Promise<Element | null>((resolve) => {
                    setTimeout(() => {
                        const result = this.safeQuerySelector(selector, retryCount + 1);
                        if (result instanceof Promise) {
                            result.then(resolve);
                        } else {
                            resolve(result);
                        }
                    }, 100 * (retryCount + 1)); // Exponential backoff
                });
            }

            return null;
        } catch (error) {
            console.warn(`Error querying selector "${selector}":`, error);
            return null;
        }
    }

    // Safe nextSibling dengan null check
    public safeNextSibling(element: Element | null): Element | null {
        try {
            if (!element) {
                console.warn('Element is null, cannot get nextSibling');
                return null;
            }

            const nextSibling = element.nextSibling;
            if (!nextSibling) {
                return null;
            }

            // Check if nextSibling is an Element (not Text, Comment, etc.)
            if (nextSibling.nodeType === Node.ELEMENT_NODE) {
                return nextSibling as Element;
            }

            // If nextSibling is not an Element, find the next Element sibling
            let current: ChildNode | null = nextSibling;
            while (current && current.nodeType !== Node.ELEMENT_NODE) {
                current = current.nextSibling;
            }

            return current as Element | null;
        } catch (error) {
            console.error('Error getting nextSibling:', error);
            return null;
        }
    }

    // Safe previousSibling dengan null check
    public safePreviousSibling(element: Element | null): Element | null {
        try {
            if (!element) {
                console.warn('Element is null, cannot get previousSibling');
                return null;
            }

            const previousSibling = element.previousSibling;
            if (!previousSibling) {
                return null;
            }

            // Check if previousSibling is an Element
            if (previousSibling.nodeType === Node.ELEMENT_NODE) {
                return previousSibling as Element;
            }

            // If previousSibling is not an Element, find the previous Element sibling
            let current: ChildNode | null = previousSibling;
            while (current && current.nodeType !== Node.ELEMENT_NODE) {
                current = current.previousSibling;
            }

            return current as Element | null;
        } catch (error) {
            console.error('Error getting previousSibling:', error);
            return null;
        }
    }

    // Safe parent element dengan null check
    public safeParentElement(element: Element | null): Element | null {
        try {
            if (!element) {
                console.warn('Element is null, cannot get parentElement');
                return null;
            }

            return element.parentElement;
        } catch (error) {
            console.error('Error getting parentElement:', error);
            return null;
        }
    }

    // Safe child elements dengan null check
    public safeChildren(element: Element | null): Element[] {
        try {
            if (!element) {
                console.warn('Element is null, cannot get children');
                return [];
            }

            const children = Array.from(element.children);
            return children.filter(child => child.nodeType === Node.ELEMENT_NODE) as Element[];
        } catch (error) {
            console.error('Error getting children:', error);
            return [];
        }
    }

    // Safe first child element
    public safeFirstChild(element: Element | null): Element | null {
        try {
            if (!element) {
                return null;
            }

            const firstChild = element.firstElementChild;
            return firstChild;
        } catch (error) {
            console.error('Error getting firstChild:', error);
            return null;
        }
    }

    // Safe last child element
    public safeLastChild(element: Element | null): Element | null {
        try {
            if (!element) {
                return null;
            }

            const lastChild = element.lastElementChild;
            return lastChild;
        } catch (error) {
            console.error('Error getting lastChild:', error);
            return null;
        }
    }

    // Safe attribute access
    public safeGetAttribute(element: Element | null, attribute: string): string | null {
        try {
            if (!element) {
                return null;
            }

            return element.getAttribute(attribute);
        } catch (error) {
            console.error(`Error getting attribute "${attribute}":`, error);
            return null;
        }
    }

    // Safe set attribute
    public safeSetAttribute(element: Element | null, attribute: string, value: string): boolean {
        try {
            if (!element) {
                return false;
            }

            element.setAttribute(attribute, value);
            return true;
        } catch (error) {
            console.error(`Error setting attribute "${attribute}":`, error);
            return false;
        }
    }

    // Safe DOM manipulation dengan error handling
    public safeDOMOperation<T>(
        operation: () => T,
        fallback?: () => T,
        errorMessage?: string
    ): T | undefined {
        try {
            return operation();
        } catch (error) {
            console.error(errorMessage || 'DOM operation failed:', error);

            if (fallback) {
                try {
                    return fallback();
                } catch (fallbackError) {
                    console.error('Fallback operation also failed:', fallbackError);
                }
            }

            return undefined;
        }
    }

    // Wait for DOM element to be available
    public waitForElement(selector: string, timeout = 5000): Promise<Element | null> {
        return new Promise((resolve) => {
            const startTime = Date.now();

            const checkElement = () => {
                const element = document.querySelector(selector);

                if (element) {
                    resolve(element);
                    return;
                }

                if (Date.now() - startTime > timeout) {
                    console.warn(`Timeout waiting for element: ${selector}`);
                    resolve(null);
                    return;
                }

                requestAnimationFrame(checkElement);
            };

            checkElement();
        });
    }

    // Check if DOM is ready
    public isDOMReady(): boolean {
        return document.readyState === 'complete' || document.readyState === 'interactive';
    }

    // Wait for DOM to be ready
    public waitForDOMReady(): Promise<void> {
        return new Promise((resolve) => {
            if (this.isDOMReady()) {
                resolve();
                return;
            }

            document.addEventListener('DOMContentLoaded', () => resolve());
        });
    }

    // Safe event listener attachment
    public safeAddEventListener(
        element: Element | null,
        event: string,
        handler: EventListener,
        options?: AddEventListenerOptions
    ): boolean {
        try {
            if (!element) {
                console.warn('Element is null, cannot add event listener');
                return false;
            }

            element.addEventListener(event, handler, options);
            return true;
        } catch (error) {
            console.error(`Error adding event listener for "${event}":`, error);
            return false;
        }
    }

    // Safe event listener removal
    public safeRemoveEventListener(
        element: Element | null,
        event: string,
        handler: EventListener,
        options?: EventListenerOptions
    ): boolean {
        try {
            if (!element) {
                console.warn('Element is null, cannot remove event listener');
                return false;
            }

            element.removeEventListener(event, handler, options);
            return true;
        } catch (error) {
            console.error(`Error removing event listener for "${event}":`, error);
            return false;
        }
    }
}

// Export singleton instance
export const domUtils = DOMUtils.getInstance();

// Helper functions untuk backward compatibility
export const safeQuerySelector = (selector: string) => domUtils.safeQuerySelector(selector);
export const safeNextSibling = (element: Element | null) => domUtils.safeNextSibling(element);
export const safePreviousSibling = (element: Element | null) => domUtils.safePreviousSibling(element);
export const safeParentElement = (element: Element | null) => domUtils.safeParentElement(element);
export const safeChildren = (element: Element | null) => domUtils.safeChildren(element);
export const safeFirstChild = (element: Element | null) => domUtils.safeFirstChild(element);
export const safeLastChild = (element: Element | null) => domUtils.safeLastChild(element);
export const safeGetAttribute = (element: Element | null, attribute: string) => domUtils.safeGetAttribute(element, attribute);
export const safeSetAttribute = (element: Element | null, attribute: string, value: string) => domUtils.safeSetAttribute(element, attribute, value);
export const safeDOMOperation = <T>(operation: () => T, fallback?: () => T, errorMessage?: string) => domUtils.safeDOMOperation(operation, fallback, errorMessage);
export const waitForElement = (selector: string, timeout?: number) => domUtils.waitForElement(selector, timeout);
export const waitForDOMReady = () => domUtils.waitForDOMReady();
export const isDOMReady = () => domUtils.isDOMReady();

/**
 * Mendapatkan informasi CSRF token dari cookie (XSRF-TOKEN) atau meta tag (csrf-token)
 * XSRF-TOKEN di cookie biasanya lebih fresh karena diupdate setiap request GET
 */
export const getCSRFTokenInfo = async (): Promise<{ value: string; header: string }> => {
    try {
        // 1. Prioritas: XSRF-TOKEN dari cookie (Encrypted, but Laravel handles it via X-XSRF-TOKEN header)
        const xsrfToken = document.cookie
            .split('; ')
            .find(row => row.startsWith('XSRF-TOKEN='))
            ?.split('=')[1];

        if (xsrfToken) {
            return {
                value: decodeURIComponent(xsrfToken),
                header: 'X-XSRF-TOKEN'
            };
        }

        // 2. Fallback: Meta tag (Static, usually from initial page load)
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            const content = metaTag.getAttribute('content');
            if (content) {
                return { value: content, header: 'X-CSRF-TOKEN' };
            }
        }

        // 3. Last resort: Wait a bit for meta tag if it's missing (rare)
        const delayedMetaTag = await domUtils.waitForElement('meta[name="csrf-token"]', 2000);
        if (delayedMetaTag) {
            const content = domUtils.safeGetAttribute(delayedMetaTag, 'content');
            if (content) {
                return { value: content, header: 'X-CSRF-TOKEN' };
            }
        }

        return { value: '', header: 'X-CSRF-TOKEN' };
    } catch (error) {
        console.warn('Could not retrieve CSRF token:', error);
        return { value: '', header: 'X-CSRF-TOKEN' };
    }
};

/**
 * Shortcut untuk mendapatkan nilai CSRF token saja
 */
export const getCSRFToken = async (): Promise<string> => {
    const info = await getCSRFTokenInfo();
    return info.value;
};
