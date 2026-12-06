import { Controller } from '@hotwired/stimulus';

export default class extends Controller {

    static targets = ['output'];

    static values = {
        count: Number,
        newCount: Number,
    };

    connect() {
        this.update();
    }

    increment() {
        this.countValue++;
        this.update();
    }

    decrement() {
        this.countValue--;
        this.update();
    }

    reset() {
        this.countValue = 0;
        this.update();
    }

    update() {
        this.outputTarget.textContent = this.countValue;
        this.newCountValue = this.countValue - 1;
    }
}