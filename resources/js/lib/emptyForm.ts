type ResettableForm = {
    defaults: (values: Record<string, any>) => unknown;
    reset: () => unknown;
    clearErrors: () => unknown;
};

export function emptyForm(form: ResettableForm, values: Record<string, any>): void {
    form.defaults(values);
    form.reset();
    form.clearErrors();
}
